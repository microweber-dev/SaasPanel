<?php

namespace Modules\SaasPanel\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use MicroweberPackages\User\Models\User;
use Modules\Billing\Models\SubscriptionPlan;
use Modules\Order\Models\Order;
use Modules\SaasPanel\Models\Website;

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

        return $this->provisionWebsite($website, $data['plan'] ?? null);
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

        $res = $this->api->createDomain($this->buildCreatePayload($website, $virtualminPlan));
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
    public function provisionWebsite(Website $website, ?string $virtualminPlan = null): Website
    {
        if (! $this->api->isConfigured()) {
            return $this->fail($website, 'Virtualmin API is not configured (set SAAS_VIRTUALMIN_API_* in .env).');
        }

        $website->forceFill(['status' => Website::STATUS_BUILDING, 'error_message' => null])->save();

        $res = $this->api->createDomain($this->buildCreatePayload($website, $virtualminPlan));
        if (! $res['ok']) {
            return $this->fail($website, $this->createErrorMessage($res));
        }

        return $this->pollUntilActive($website);
    }

    /**
     * Build the Virtualmin create-domain payload for a website row.
     */
    protected function buildCreatePayload(Website $website, ?string $virtualminPlan = null): array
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
            'db_driver' => $data['db_driver'] ?? $defaults['db_driver'] ?? 'mysql',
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
        $remoteStatus = (string) ($install['status'] ?? 'active');
        $website->forceFill([
            'remote_installation_id' => $install['id'] ?? $website->remote_installation_id,
            'system_username' => $install['system_username'] ?? $website->system_username,
            'status' => $remoteStatus === 'active' ? Website::STATUS_ACTIVE : $remoteStatus,
            'error_message' => null,
        ])->save();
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
}
