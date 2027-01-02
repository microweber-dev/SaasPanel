<?php

namespace Modules\SaasPanel\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use MicroweberPackages\User\Models\User;
use Modules\Billing\Models\SubscriptionPlan;
use Modules\Order\Models\Order;
use Modules\SaasPanel\Models\Website;
use Modules\SaasPanel\Services\PreparedPool;

/**
 * Orchestrates SaaS website creation: builds the free subdomain, calls the
 * Virtualmin plugin API to provision the domain + Microweber install, and
 * records/updates the local Website row. Provisioning on the host is async
 * (create-domain returns 202), so we poll installations for a bounded time
 * and otherwise leave the site "building" for a later status sync.
 */
class WebsiteProvisioner
{
    public function __construct(protected VirtualminApiClient $api) {}

    /**
     * Create a Website row + provision it immediately.
     *
     * @param array{subdomain:string,name?:string,template?:string,db_driver?:string,install_type?:string,user_id?:int|null,subscription_plan_id?:int|null,plan?:string|null} $data
     */
    public function provision(array $data): Website
    {
        $website = $this->makeWebsiteRow($data, Website::STATUS_BUILDING);

        return $this->provisionWebsite($website, $data['plan'] ?? null, (bool) ($data['default_content'] ?? true));
    }

    /**
     * Create a Website row + kick off provisioning WITHOUT blocking the web
     * request on the full provisioning poll. The remote create-domain call
     * returns fast (202 async), so we fire it, do one short "quick peek" (many
     * symlink/sqlite installs are web-reachable within a few seconds) and
     * return — leaving the row "building" for the client-side progress screen
     * (BuildingWebsite) to poll to completion. This is the interactive path.
     */
    public function provisionAsync(array $data): Website
    {
        $website = $this->makeWebsiteRow($data, Website::STATUS_BUILDING);

        return $this->startProvision($website, $data['plan'] ?? null);
    }

    /**
     * Fire the remote create for a persisted row, then quick-peek only.
     * Leaves the row "building" when the install isn't up yet (no long block).
     */
    public function startProvision(Website $website, ?string $virtualminPlan = null): Website
    {
        if (! $this->api->isConfigured()) {
            return $this->fail($website, 'Virtualmin API is not configured (set SAAS_VIRTUALMIN_API_* in .env).');
        }

        $website->forceFill(['status' => Website::STATUS_BUILDING, 'error_message' => null])->save();

        // Build BLANK (no default content). Baking template/generic content into
        // microweber:install runs the structure-restore against an incomplete
        // mid-install schema (module migrations like media.is_synced_to_cdn not
        // yet applied): the row insert throws, the restore transaction rolls back
        // and leaves core tables (content, media) MISSING -> every page 500s. We
        // import the chosen template on the fully-migrated blank DB once the site
        // goes active (applyInstall -> maybeApplyTemplate), exactly like a
        // prepared-pool claim.
        $res = $this->api->createDomain($this->buildCreatePayload($website, $virtualminPlan, false));
        if (! $res['ok']) {
            return $this->fail($website, $this->createErrorMessage($res));
        }

        return $this->pollUntilActive($website, (int) config('saaspanel.provision_quick_peek_seconds', 8));
    }

    /**
     * Provision (or re-provision) an already-persisted Website row, blocking on
     * the full provisioning poll. Used by background paths (the paid-order
     * listener, CLI) where blocking is acceptable.
     */
    public function provisionWebsite(Website $website, ?string $virtualminPlan = null, bool $defaultContent = true): Website
    {
        if (! $this->api->isConfigured()) {
            return $this->fail($website, 'Virtualmin API is not configured (set SAAS_VIRTUALMIN_API_* in .env).');
        }

        $website->forceFill(['status' => Website::STATUS_BUILDING, 'error_message' => null])->save();

        $res = $this->api->createDomain($this->buildCreatePayload($website, $virtualminPlan, $defaultContent));
        if (! $res['ok']) {
            return $this->fail($website, $this->createErrorMessage($res));
        }

        return $this->pollUntilActive($website);
    }

    /**
     * Build the Virtualmin create-domain payload for a website row.
     */
    protected function buildCreatePayload(Website $website, ?string $virtualminPlan = null, bool $defaultContent = true): array
    {
        $defaults = (array) config('saaspanel.defaults');
        $payload = [
            'domain' => $website->domain,
            'password' => Str::password(20, symbols: false),
            'with_microweber' => true,
            'template' => $website->template_name,
            'db_driver' => $website->db_driver,
            'install_type' => $website->install_type,
            'language' => $defaults['language'] ?? 'en',
            // Prepared-pool sites are built blank (no default content) so one
            // site can be retargeted to any template at claim time.
            'default_content' => $defaultContent,
        ];
        $plan = $virtualminPlan ?? ($defaults['plan'] ?? null);
        if (! empty($plan)) {
            $payload['plan'] = $plan;
        }

        return $payload;
    }

    protected function createErrorMessage(array $res): string
    {
        return (string) (data_get($res, 'body.message')
            ?? data_get($res, 'body.error')
            ?? ('create-domain failed (HTTP ' . ($res['status'] ?? '?') . ')'));
    }

    /**
     * Entitlement-aware entry point for the customer-facing flow.
     *
     * Free plan  -> provision immediately (no payment needed).
     * Paid plan  -> create a PENDING website carrying the chosen subdomain and
     *               return it; the caller runs checkout, and the paid-order
     *               listener (provisionForOrder) finishes provisioning.
     *
     * @return array{website:Website,requires_payment:bool}
     */
    public function provisionForPlan(User $user, SubscriptionPlan $plan, string $subdomain, array $overrides = []): array
    {
        $data = array_merge([
            'subdomain' => $subdomain,
            'user_id' => $user->id,
            'subscription_plan_id' => $plan->id,
        ], $overrides);

        if ($this->planIsFree($plan)) {
            // Instant path: hand out a ready prepared site when one is available.
            $claimed = $this->claimPrepared($data);
            if ($claimed) {
                return ['website' => $claimed, 'requires_payment' => false];
            }

            $website = $this->makeWebsiteRow($data, Website::STATUS_BUILDING);
            $this->startProvision($website);

            return ['website' => $website, 'requires_payment' => false];
        }

        $website = $this->makeWebsiteRow($data, Website::STATUS_PENDING);

        return ['website' => $website, 'requires_payment' => true];
    }

    /**
     * Provision the website tied to a freshly-paid hosting order. Idempotent:
     * an already-active website for the (user, plan) pair is left untouched.
     */
    public function provisionForOrder(Order $order): ?Website
    {
        $plan = $this->resolveHostingPlanFromOrder($order);
        if (! $plan) {
            return null;
        }

        $userId = $order->created_by ?? $order->user_id ?? null;

        // Prefer a pending website created at checkout (it carries the subdomain).
        $website = Website::query()
            ->where('subscription_plan_id', $plan->id)
            ->when($userId, fn ($q) => $q->where('user_id', $userId))
            ->whereIn('status', [Website::STATUS_PENDING, Website::STATUS_ERROR])
            ->latest('id')
            ->first();

        if ($website && $website->isActive()) {
            return $website;
        }

        if (! $website) {
            // No pre-created row — derive a subdomain and build one now.
            $website = $this->makeWebsiteRow([
                'subdomain' => $this->deriveSubdomain($order, $userId),
                'user_id' => $userId,
                'subscription_plan_id' => $plan->id,
            ], Website::STATUS_BUILDING);
        }

        $website->forceFill(['order_id' => $order->id])->save();

        return $this->provisionWebsite($website);
    }

    /**
     * Interactive customer create for the no-plan (free) flow: hand out a ready
     * prepared site when one exists (instant, already active), otherwise fall
     * back to the non-blocking async provision. Does NOT recurse into the pool
     * builder (which calls provision() directly).
     */
    public function provisionForCustomer(array $data): Website
    {
        $claimed = $this->claimPrepared($data);
        if ($claimed) {
            return $claimed;
        }

        return $this->provisionAsync($data);
    }

    /**
     * Try to claim a ready (blank) prepared site and apply the requested
     * template + its default content to it. The pool is template-agnostic, so
     * the chosen template is installed here rather than matched at claim.
     * Returns null when prepared accounts are disabled or the pool is empty.
     *
     * Resilient: if the content apply fails, the claimed (active) site is still
     * returned — an instant create is never blocked by a content-import hiccup;
     * the owner lands on an active site and can retry the template from admin.
     */
    protected function claimPrepared(array $data): ?Website
    {
        $userId = $data['user_id'] ?? (function_exists('user_id') ? user_id() : null);
        if (empty($userId)) {
            return null;
        }

        $defaults = (array) config('saaspanel.defaults');
        $template = $data['template'] ?? $defaults['template'] ?? 'Bootstrap';

        $site = app(PreparedPool::class)->claim([
            'user_id' => $userId,
            'name' => $data['name'] ?? ($data['subdomain'] ?? null),
            'subdomain' => $data['subdomain'] ?? null,
            'subscription_plan_id' => $data['subscription_plan_id'] ?? null,
            'template' => $template,
        ]);

        if (! $site) {
            return null;
        }

        // The claimed pool site is already active + blank. If the customer chose
        // a REAL template its content must be imported — but that is a slow
        // manager→tenant call that MUST NOT block the create response.
        //
        // CRITICAL: under mod_fcgid there is no fastcgi_finish_request(), so
        // dispatch(...)->afterResponse() does NOT defer — the callback runs
        // inside terminate() BEFORE the response is flushed to the browser. That
        // is exactly what left customers stuck on "Redirecting…" while the
        // template import ran. So we detach a real background OS process to do
        // the import and flip the site ACTIVE, and return instantly. The branded
        // build-progress screen (SSE) observes the TEMPLATING → ACTIVE flip live.
        $language = (string) ($defaults['language'] ?? 'en');

        if ($this->templateNeedsContentApply($template)) {
            $site->forceFill(['status' => Website::STATUS_TEMPLATING])->save();
            if (! $this->dispatchFinalizeClaim($site)) {
                // Could not detach (exec disabled / unavailable): don't strand the
                // customer on the loading screen — hand them the active (blank)
                // site; they can apply the template from admin. This falls back to
                // a BLOCKING inline apply only as a last resort is avoided — we
                // prefer an instant blank site over a hung request.
                $site->forceFill(['status' => Website::STATUS_ACTIVE])->save();
            }
        } elseif (! $site->isActive()) {
            // Blank / default template: nothing to import — the pool site is ready
            // as-is (it is already active, but be defensive).
            $site->forceFill(['status' => Website::STATUS_ACTIVE])->save();
        }

        return $site;
    }

    /**
     * Does this template need a content import on claim? The pool substrate is
     * built blank, so only the genuinely-contentless default substrate needs
     * nothing applied. This set MUST match maybeApplyTemplate()'s skip set (the
     * fresh-build path) or the two create paths diverge.
     *
     * NOTE: 'Base' is NOT skipped. The funnel's "Blank" option maps to the Base
     * template, which ships a real mw_default_content.zip — the clean
     * "Welcome to your new website" starter page (Home/About/Contact) shown on
     * the template preview card. Skipping it left pool-claimed Blank sites on the
     * raw substrate (current_template=Bootstrap + whatever content the build
     * seeded, e.g. the core install demo) instead of the promised welcome page —
     * the exact "I picked Blank but got the Big template" defect. Applying Base
     * sets current_template=Base and installs the welcome starter, matching the
     * preview and the fresh-build path.
     */
    protected function templateNeedsContentApply(string $template): bool
    {
        $defaultTpl = (string) (config('saaspanel.defaults.template') ?? 'Bootstrap');

        return ! ($template === ''
            || strcasecmp($template, $defaultTpl) === 0
            || strcasecmp($template, 'bootstrap') === 0
            || strcasecmp($template, 'default') === 0);
    }

    /**
     * Finish an instantly-claimed prepared site: import the chosen template's
     * content, then flip it ACTIVE. Best-effort — a content hiccup never strands
     * the customer (the site still goes active, blank). Called by the detached
     * `saas:finalize-claim` process (see dispatchFinalizeClaim()).
     */
    public function finalizeClaim(Website $website, ?string $template = null, ?string $language = null): void
    {
        $template = $template ?? (string) $website->template_name;
        $language = $language ?? (string) (config('saaspanel.defaults.language') ?? 'en');

        try {
            $applied = $this->api->applyTemplate($website->domain, $template, $language);
            if (! $applied) {
                Log::warning("SaasPanel finalizeClaim: applyTemplate failed for {$website->domain} ({$template}); activating blank site.");
            }
        } catch (\Throwable $e) {
            Log::warning("SaasPanel finalizeClaim: applyTemplate threw for {$website->domain} ({$template}): " . $e->getMessage());
        }

        if ($fresh = Website::find($website->id)) {
            $fresh->forceFill(['status' => Website::STATUS_ACTIVE])->save();
        }
    }

    /**
     * Detach a background OS process running `saas:finalize-claim` for this site
     * (template import + flip ACTIVE), fully decoupled from the web request so
     * the create response returns instantly. `setsid nohup … &` detaches it from
     * the fcgid worker's process group so a worker recycle won't kill it.
     * Returns false when a background process could not be launched.
     */
    protected function dispatchFinalizeClaim(Website $website): bool
    {
        if (! function_exists('exec') || in_array('exec', $this->disabledFunctions(), true)) {
            return false;
        }

        $php = $this->phpCliBinary();
        $artisan = base_path('artisan');
        $log = storage_path('logs/saas-claim.log');

        $cmd = sprintf(
            'cd %s && setsid nohup %s %s saas:finalize-claim %d >> %s 2>&1 &',
            escapeshellarg(base_path()),
            escapeshellarg($php),
            escapeshellarg($artisan),
            (int) $website->id,
            escapeshellarg($log)
        );

        try {
            $code = 0;
            @exec($cmd, $out, $code);

            return $code === 0;
        } catch (\Throwable $e) {
            Log::warning('SaasPanel dispatchFinalizeClaim exec failed: ' . $e->getMessage());

            return false;
        }
    }

    /** disable_functions as a trimmed list (cached). */
    protected function disabledFunctions(): array
    {
        static $list = null;
        if ($list === null) {
            $list = array_filter(array_map('trim', explode(',', (string) ini_get('disable_functions'))));
        }

        return $list;
    }

    /** Best available CLI php binary for detached artisan runs. */
    protected function phpCliBinary(): string
    {
        $candidates = array_filter([
            getenv('MW_PHP_CLI') ?: null,
            '/usr/bin/php8.4',
            '/usr/bin/php',
            'php8.4',
            'php',
        ]);

        foreach ($candidates as $c) {
            if (str_contains((string) $c, '/')) {
                if (@is_executable($c)) {
                    return $c;
                }
            } else {
                return $c; // bare name on PATH — trust it
            }
        }

        return 'php';
    }

    public function planIsFree(SubscriptionPlan $plan): bool
    {
        return (float) ($plan->price ?? 0) <= 0.0;
    }

    public function isHostingPlan(SubscriptionPlan $plan): bool
    {
        $groupSku = (string) config('saaspanel.plan_group_sku', 'hosting');

        return optional($plan->group)->sku === $groupSku;
    }

    protected function resolveHostingPlanFromOrder(Order $order): ?SubscriptionPlan
    {
        if ($order->rel_type !== morph_name(SubscriptionPlan::class) || empty($order->rel_id)) {
            return null;
        }
        $plan = SubscriptionPlan::find($order->rel_id);
        if (! $plan || ! $this->isHostingPlan($plan)) {
            return null;
        }

        return $plan;
    }

    protected function makeWebsiteRow(array $data, string $status): Website
    {
        $defaults = (array) config('saaspanel.defaults');
        $baseDomain = (string) config('saaspanel.base_domain');
        $subdomain = $this->sanitizeSubdomain($data['subdomain'] ?? '');
        $domain = $subdomain . '.' . $baseDomain;

        return Website::create([
            'name' => $data['name'] ?? $subdomain,
            'domain' => $domain,
            'domain_type' => 'free_domain',
            'free_domain_name' => $subdomain,
            'status' => $status,
            'user_id' => $data['user_id'] ?? (function_exists('user_id') ? user_id() : null),
            'subscription_plan_id' => $data['subscription_plan_id'] ?? null,
            'template_name' => $data['template'] ?? $defaults['template'] ?? 'Bootstrap',
            'db_driver' => $data['db_driver'] ?? $defaults['db_driver'] ?? 'sqlite',
            'install_type' => $data['install_type'] ?? $defaults['install_type'] ?? 'symlink',
            'admin_username' => 'admin',
            'admin_email' => 'admin@' . $domain,
        ]);
    }

    public function refreshStatus(Website $website): Website
    {
        if (empty($website->domain)) {
            return $website;
        }
        $install = $this->api->getInstallationByDomain($website->domain);
        if ($install) {
            $this->applyInstall($website, $install);
        }

        return $website;
    }

    /**
     * Connect a customer-owned custom domain to an active site as a Virtualmin
     * alias. Returns ['ok' => bool, 'message' => string]. On success the row
     * records the custom domain in a "pending" state (serving once the
     * customer's DNS resolves to the host and HTTPS is issued).
     */
    public function connectCustomDomain(Website $website, string $customDomain): array
    {
        $domain = $this->normalizeCustomDomain($customDomain);

        if ($domain === '' || ! $this->isValidDomain($domain)) {
            return ['ok' => false, 'message' => __('Please enter a valid domain, e.g. www.yourbrand.com')];
        }
        if (! $website->isActive() || empty($website->domain)) {
            return ['ok' => false, 'message' => __('This site is not ready yet. Finish provisioning first.')];
        }
        if ($domain === strtolower((string) $website->domain)) {
            return ['ok' => false, 'message' => __('That is already your site address.')];
        }
        if (! $this->api->isConfigured()) {
            return ['ok' => false, 'message' => __('Domain connection is not available right now.')];
        }

        $res = $this->api->addDomainAlias($website->domain, $domain);
        if (! $res['ok']) {
            $status = (int) ($res['status'] ?? 0);
            // 0 (transport) / 404 (endpoint not deployed) / 5xx: don't leak raw
            // framework text — show a friendly "try later". Surface the API's own
            // message only for actionable client errors (409 taken, 422 invalid).
            if ($status === 0 || $status === 404 || $status >= 500) {
                return ['ok' => false, 'message' => __('Domain connection is temporarily unavailable. Please try again shortly.')];
            }

            $msg = (string) (data_get($res, 'body.message')
                ?? data_get($res, 'body.error')
                ?? __('We could not connect that domain. Please check it and try again.'));

            return ['ok' => false, 'message' => $msg];
        }

        $website->forceFill([
            'custom_domain' => $domain,
            'custom_domain_status' => 'pending',
        ])->save();

        return ['ok' => true, 'message' => __('Domain connected. Point an A record for :domain at your site, then give DNS a few minutes.', ['domain' => $domain])];
    }

    /**
     * Flip a connected custom domain from "pending" to "active" once it is
     * actually serving this site. Nothing else advances the status, so a
     * scheduled command (saas:sync-custom-domains) calls this periodically.
     *
     * "Serving" means two independent signals agree:
     *   1. DNS — the custom domain resolves to the SAME host IP as the SaaS
     *      base domain (i.e. the customer pointed their A record at us), and
     *   2. HTTP — a request to the domain returns a 2xx/3xx from that host
     *      (the Virtualmin alias vhost is answering, not a parked page).
     *
     * Returns true only when it transitioned pending → active.
     */
    public function syncCustomDomainStatus(Website $website): bool
    {
        $domain = strtolower(trim((string) $website->custom_domain));
        if ($domain === '' || (string) $website->custom_domain_status === 'active') {
            return false;
        }

        $serverIp = $this->resolveHostIp($this->baseDomain());
        $domainIp = $this->resolveHostIp($domain);

        // Not pointed at us yet (NXDOMAIN returns the host unchanged, or it
        // resolves somewhere else) — stay pending, try again next run.
        if ($domainIp === null || $serverIp === null || $domainIp !== $serverIp) {
            return false;
        }

        if (! $this->domainIsServing($domain)) {
            return false;
        }

        $website->forceFill(['custom_domain_status' => 'active'])->save();

        return true;
    }

    /** Resolve a hostname's IPv4, or null when it does not resolve. */
    protected function resolveHostIp(string $host): ?string
    {
        $host = trim($host);
        if ($host === '') {
            return null;
        }
        $ip = gethostbyname($host);

        // gethostbyname returns the input unchanged on failure.
        return ($ip !== $host && filter_var($ip, FILTER_VALIDATE_IP)) ? $ip : null;
    }

    /** True when an HTTP(S) request to the domain is answered (2xx/3xx). */
    protected function domainIsServing(string $domain): bool
    {
        try {
            $resp = Http::timeout(8)
                ->withOptions(['allow_redirects' => false, 'verify' => false])
                ->get('https://' . $domain . '/');

            return $resp->status() >= 200 && $resp->status() < 400;
        } catch (\Throwable $e) {
            return false;
        }
    }

    protected function baseDomain(): string
    {
        return (string) config('saaspanel.base_domain', 'sites.microweber.page');
    }

    protected function normalizeCustomDomain(string $raw): string
    {
        $d = strtolower(trim($raw));
        $d = preg_replace('#^https?://#', '', $d);   // strip scheme
        $d = preg_replace('#/.*$#', '', $d);          // strip path
        return trim($d, '.');
    }

    protected function isValidDomain(string $domain): bool
    {
        return (bool) preg_match('/^[a-z0-9]([a-z0-9\-]*[a-z0-9])?(\.[a-z0-9]([a-z0-9\-]*[a-z0-9])?)+$/', $domain)
            && strlen($domain) <= 253;
    }

    protected function pollUntilActive(Website $website, ?int $seconds = null): Website
    {
        $deadline = time() + ($seconds ?? (int) config('saaspanel.provision_poll_seconds', 90));
        $interval = max(2, (int) config('saaspanel.provision_poll_interval', 6));

        while (time() < $deadline) {
            $install = $this->api->getInstallationByDomain($website->domain);
            if ($install) {
                $this->applyInstall($website, $install);
                if ($website->isActive()) {
                    return $website;
                }
            }
            sleep($interval);
        }

        return $website;
    }

    protected function applyInstall(Website $website, array $install): void
    {
        $wasActive = $website->isActive();
        $remoteStatus = (string) ($install['status'] ?? 'active');
        $nowActive = $remoteStatus === 'active';
        $website->forceFill([
            'remote_installation_id' => $install['id'] ?? $website->remote_installation_id,
            'system_username' => $install['system_username'] ?? $website->system_username,
            'status' => $nowActive ? Website::STATUS_ACTIVE : $remoteStatus,
            'error_message' => null,
        ])->save();

        // On the building/pending -> active transition, finish the site.
        // Runs once: on later refreshes the site is already active so
        // $wasActive short-circuits.
        if (! $wasActive && $nowActive) {
            if ($website->is_prepared) {
                // already a ready pool site; nothing to do
            } elseif ($this->isPreparedOwnerSite($website)) {
                // A blank pool site that finished building AFTER the fill's
                // quick-peek (buildOne only flags sites active immediately).
                // Flag it ready + hidden so it becomes claimable.
                $website->forceFill(['is_prepared' => true, 'is_hidden' => 1])->save();
            } else {
                // Customer site: import the chosen template content onto the
                // now fully-migrated blank DB (async sites are built blank).
                $this->maybeApplyTemplate($website);
            }
        }
    }

    /**
     * Is this row one of the prepared-accounts pool owner's blank sites?
     */
    protected function isPreparedOwnerSite(Website $website): bool
    {
        static $ownerId = null;
        if ($ownerId === null) {
            $username = (string) config('saaspanel.prepared.owner_username', '__prepared_accounts_owner__');
            $ownerId = (int) (User::where('username', $username)->value('id') ?? 0);
        }

        return $ownerId > 0 && (int) $website->user_id === $ownerId;
    }

    /**
     * Import the site's chosen template + default content via the manager's
     * apply-template endpoint (mw:install-template-content on the tenant). No-op
     * for blank/default sites. Best-effort: a content hiccup never un-activates
     * the site.
     */
    protected function maybeApplyTemplate(Website $website): void
    {
        $template = (string) $website->template_name;
        $defaultTpl = (string) (config('saaspanel.defaults.template') ?? 'Bootstrap');
        if ($template === ''
            || strcasecmp($template, $defaultTpl) === 0
            || strcasecmp($template, 'bootstrap') === 0
            || strcasecmp($template, 'default') === 0) {
            return;
        }
        $language = (string) (config('saaspanel.defaults.language') ?? 'en');
        try {
            $applied = $this->api->applyTemplate($website->domain, $template, $language);
            if (! $applied) {
                Log::warning("SaasPanel applyInstall: applyTemplate failed for {$website->domain} ({$template}).");
            }
        } catch (\Throwable $e) {
            Log::warning("SaasPanel applyInstall: applyTemplate threw for {$website->domain}: " . $e->getMessage());
        }
    }

    protected function fail(Website $website, string $message): Website
    {
        $website->forceFill([
            'status' => Website::STATUS_ERROR,
            'error_message' => $message,
        ])->save();

        return $website;
    }

    protected function deriveSubdomain(Order $order, ?int $userId): string
    {
        $base = null;
        if ($userId && ($user = User::find($userId))) {
            $base = $user->username ?: Str::before((string) $user->email, '@');
        }
        $base = $base ?: ('site-' . ($order->id ?? Str::lower(Str::random(5))));

        return $this->sanitizeSubdomain($base);
    }

    protected function sanitizeSubdomain(string $raw): string
    {
        $s = strtolower(trim($raw));
        $s = preg_replace('/[^a-z0-9-]/', '-', $s);
        $s = trim(preg_replace('/-+/', '-', $s), '-');

        return $s !== '' ? $s : ('site-' . Str::lower(Str::random(6)));
    }

    /**
     * The new site's admin login page. For true token-SSO into the site use
     * siteLoginUrl() (LoginWithToken via the plugin), which falls back here.
     */
    public function adminUrl(Website $website): ?string
    {
        return $website->domain ? ('https://' . $website->domain . '/admin') : null;
    }

    /**
     * One-click SSO into the tenant site's admin via the LoginWithToken module
     * (minted through the Virtualmin plugin). Falls back to the plain /admin
     * login page if a token could not be minted.
     */
    public function siteLoginUrl(Website $website): ?string
    {
        if (empty($website->domain)) {
            return null;
        }
        $url = $this->api->siteAdminLoginUrl($website->domain);

        return $url ?: $this->adminUrl($website);
    }

    /**
     * One-click SSO straight into the tenant site's Live Edit. Mints a FRESH
     * token (tokens may be single-use, so this must not share the one minted for
     * the plain admin link) and appends a same-site `redirect` into /admin/live-edit,
     * which the tenant honours after login. Falls back to the /admin login page's
     * live-edit redirect if a token could not be minted.
     *
     * When $openAiChat is true the redirect carries `mw_ai_open=1`, which the
     * Live Edit canvas (iframe-page.blade.php) reads to auto-open the AI chat
     * sidebar on landing — so the owner lands ready to describe changes.
     */
    public function siteLiveEditLoginUrl(Website $website, bool $openAiChat = true, string $aiBuild = ''): ?string
    {
        $url = $this->siteLoginUrl($website);
        if (! $url) {
            return null;
        }

        $query = [];
        if ($aiBuild !== '') {
            // Seed the site's own AI agent with the customer's description so it
            // starts building immediately on landing in Live Edit. We use the
            // `mw_ai_prompt` hand-off (the same one the admin AI sidebar uses):
            // Live Edit's iframe-page server-renders it into a `mw:ai-chat:open`
            // dispatch that OPENS THE AI CHAT and auto-runs the prompt — NOT the
            // Setup Wizard. Server-rendered so it survives the canvas `?url=`
            // query rewrite and JS-bundle rebuilds.
            $query['mw_ai_prompt'] = $aiBuild;
            $query['mw_ai_mode'] = 'single';
        } elseif ($openAiChat) {
            // No build prompt: just open the AI chat so the owner lands ready to
            // describe changes.
            $query['mw_ai_open'] = '1';
        }

        $redirect = '/admin/live-edit';
        if ($query) {
            $redirect .= '?' . http_build_query($query);
        }

        $sep = str_contains($url, '?') ? '&' : '?';

        return $url . $sep . 'redirect=' . rawurlencode($redirect);
    }
}
