<?php

namespace Modules\SaasPanel\Livewire;

use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Livewire\Component;
use Modules\Billing\Models\SubscriptionPlan;
use Modules\Billing\Services\SubscriptionManager;
use Modules\SaasPanel\Models\Website;
use Modules\SaasPanel\Services\WebsiteProvisioner;
use Modules\SaasPanel\Support\TemplateCatalog;

/**
 * Custom-branded, frontend website-creation page (route /start-website/{template}).
 *
 * The branded sibling of the Filament "Create a website" profile-panel page:
 * it drives the SAME WebsiteProvisioner + Website model and the same
 * free / paid / AI-build logic, but renders in the SaaS brand chrome
 * (purple/pink, Inter — saaspanel::layouts.app) instead of the Filament admin
 * shell. The Filament page is kept as a user-panel page; this is the public
 * funnel's create step, so the whole frontend flow stays on-brand.
 */
class CreateSite extends Component
{
    public string $name = '';
    public string $subdomain = '';
    public string $template = 'Bootstrap';
    public string $plan = 'free';
    public string $ai_prompt = '';

    /** True once the visitor edits the address by hand — stops name → address syncing. */
    public bool $addressTouched = false;

    /** null = not checked yet, true = free, false = taken / invalid (see the field error). */
    public ?bool $addressAvailable = null;

    /** Arrived via the gallery's "Build with AI" shortcut: lead with the description field. */
    public bool $focusAi = false;

    /**
     * Pick up the template chosen on the gallery (route param, ?template= or
     * the session set by the gallery). Bounce guests to the branded sign-up,
     * remembering the chosen template + this page as the post-auth destination.
     */
    public function mount(string $template)
    {
        $options = $this->templateOptions();

        $requested = TemplateCatalog::has($template)
            ? $template
            : (string) (request()->query('template') ?: session('saas_start_template', ''));

        $this->template = isset($options[$requested])
            ? $requested
            : (string) (config('saaspanel.defaults.template') ?: 'Bootstrap');

        $this->focusAi = request()->boolean('ai');

        if (! Auth::check()) {
            session([
                'saas_start_template' => $this->template,
                'url.intended' => route('saas.create.start', array_filter([
                    'template' => $this->template,
                    'ai' => $this->focusAi ? 1 : null,
                ])),
            ]);

            return redirect()->route('saas.auth.register');
        }

        session()->forget('saas_start_template');

        // Pre-fill name + a free, available address so the user can create in
        // one click (Plan already defaults to Free). Everything stays editable.
        $meta = TemplateCatalog::all()[$this->template] ?? null;
        $label = (string) ($meta['label'] ?? $this->template);
        $this->name = $this->template === 'Base' ? __('My website') : ($label !== '' ? $label : __('My website'));
        $this->subdomain = $this->generateAvailableSubdomain($this->template === 'Base' ? 'my-site' : ($label ?: $this->template));
        $this->addressAvailable = true;
    }

    /**
     * A free, currently-available subdomain seeded from the template name plus a
     * short random suffix. Checks the Website table for collisions so the
     * one-click create won't bounce on "address is taken".
     */
    protected function generateAvailableSubdomain(string $seed): string
    {
        $base = $this->sanitize($seed);
        $base = $base !== '' ? substr($base, 0, 24) : 'my-site';
        $base = trim($base, '-') ?: 'my-site';

        $baseDomain = (string) config('saaspanel.base_domain');

        for ($i = 0; $i < 25; $i++) {
            $candidate = $base . '-' . random_int(1000, 9999);
            if (! Website::query()->where('domain', $candidate . '.' . $baseDomain)->exists()) {
                return $candidate;
            }
        }

        return $base . '-' . substr(md5(uniqid('', true)), 0, 6);
    }

    /**
     * Keep the address field lowercase + slug-safe, and tell the visitor right
     * away (not only on submit) whether that address is still free.
     */
    public function updatedSubdomain($value): void
    {
        $this->addressTouched = true;
        $this->subdomain = $this->sanitize((string) $value);
        $this->checkAddress();
    }

    /**
     * Until the visitor edits the address by hand, derive it from the website
     * name — one field to think about instead of two.
     */
    public function updatedName($value): void
    {
        if ($this->addressTouched) {
            return;
        }

        $slug = substr(\Illuminate\Support\Str::slug((string) $value), 0, 40);
        $slug = trim($slug, '-');
        if (strlen($slug) < 2) {
            return;
        }

        $this->subdomain = $this->addressTaken($slug)
            ? $this->generateAvailableSubdomain($slug)
            : $slug;
        $this->resetErrorBag('subdomain');
        $this->addressAvailable = true;
    }

    protected function addressTaken(string $subdomain): bool
    {
        return Website::query()
            ->where('domain', $subdomain . '.' . (string) config('saaspanel.base_domain'))
            ->exists();
    }

    /**
     * A free create hands out a READY prepared-pool site when one exists — and
     * that site keeps its OWN pre-built domain, so the web address typed here is
     * IGNORED. When that's the case we hide the address field (showing it would
     * be misleading). Best-effort on current pool state: if the pool drains
     * before submit, provisioning falls back to a live build that DOES use the
     * (auto-generated) subdomain, so hiding is safe either way.
     * task-2027-01-02 (user: "the domain name doesn't work when a prepared site
     * is used — hide it if we're going to use a prepared site").
     */
    public function usingPreparedSite(): bool
    {
        if (($this->plan ?: 'free') !== 'free') {
            return false;
        }

        try {
            $pool = app(\Modules\SaasPanel\Services\PreparedPool::class);

            return $pool->enabled()
                && Website::query()->preparedAvailable()->exists();
        } catch (\Throwable $e) {
            return false;
        }
    }

    /** Inline availability feedback for the address field. */
    protected function checkAddress(): void
    {
        $this->resetErrorBag('subdomain');
        $this->addressAvailable = null;

        if ($this->subdomain === '' || ! preg_match('/^[a-z0-9][a-z0-9-]*[a-z0-9]$/', $this->subdomain)) {
            $this->addressAvailable = false;
            $this->addError('subdomain', $this->subdomain === ''
                ? __('Please enter an address for your website.')
                : __('Use at least 2 characters: lowercase letters, numbers and dashes.'));

            return;
        }

        if ($this->addressTaken($this->subdomain)) {
            $this->addressAvailable = false;
            $this->addError('subdomain', __('That address is taken. Please choose a different address.'));

            return;
        }

        $this->addressAvailable = true;
    }

    public function create()
    {
        $user = Auth::user();
        if (! $user) {
            return redirect()->route('saas.auth.login');
        }

        $this->subdomain = $this->sanitize($this->subdomain);

        // Any user-correctable validation error must re-enable the submit button
        // (the view latches it disabled on click to prevent a double-submit, and
        // only a redirect would otherwise clear that latch). Signal the client.
        try {
            $this->validate([
                'subdomain' => ['required', 'regex:/^[a-z0-9][a-z0-9-]*[a-z0-9]$/'],
                'template' => ['required'],
            ], [
                'subdomain.required' => __('Please enter a valid address.'),
                'subdomain.regex' => __('Use lowercase letters, numbers and dashes only.'),
            ]);

            $baseDomain = (string) config('saaspanel.base_domain');
            $fqdn = $this->subdomain . '.' . $baseDomain;
            if (Website::query()->where('domain', $fqdn)->exists()) {
                throw ValidationException::withMessages([
                    'subdomain' => __('That address is taken. Please choose a different address.'),
                ]);
            }
        } catch (ValidationException $e) {
            $this->dispatch('create-failed');
            throw $e;
        }

        $overrides = [
            'name' => $this->name ?: $this->subdomain,
            'template' => $this->template ?: 'Bootstrap',
        ];

        $provisioner = app(WebsiteProvisioner::class);
        $planKey = $this->plan ?: 'free';
        $aiPrompt = trim($this->ai_prompt);

        // Free: hand out a ready prepared site when the pool has one (instant,
        // already active — so the AI build can hand off immediately); otherwise
        // fall back to a non-blocking async provision + the branded building screen.
        if ($planKey === 'free') {
            $website = $provisioner->provisionForCustomer(array_merge([
                'subdomain' => $this->subdomain,
                'user_id' => $user->id,
            ], $overrides));

            return $this->finishImmediate($website, $aiPrompt);
        }

        $plan = SubscriptionPlan::find($planKey);
        if (! $plan || ! $provisioner->isHostingPlan($plan)) {
            $this->dispatch('create-failed');
            throw ValidationException::withMessages(['plan' => __('Invalid plan selected.')]);
        }

        $result = $provisioner->provisionForPlan($user, $plan, $this->subdomain, $overrides);

        // Free hosting plan -> already provisioned.
        if (empty($result['requires_payment'])) {
            return $this->finishImmediate($result['website']);
        }

        // Paid plan -> hand off to checkout; the pending website already carries
        // the subdomain and ProvisionWebsiteOnOrderPaid finishes it after payment.
        $swap = (new SubscriptionManager())->subscribeToPlan($plan->sku, url()->current());
        if (is_object($swap) && method_exists($swap, 'toArray')) {
            $arr = $swap->toArray();
            if (! empty($arr['url'])) {
                return redirect($arr['url']);
            }
        }

        session()->flash('mwc_notice', __('Website reserved. Complete your subscription to finish creating your website.'));

        return redirect()->route('saas.projects');
    }

    protected function finishImmediate(Website $website, string $aiPrompt = '')
    {
        if ($website->status === Website::STATUS_ERROR) {
            session()->flash('mwc_error', $website->error_message ?: __('Provisioning failed. Please try again or contact support.'));

            return redirect()->route('saas.projects');
        }

        // Always hand off to the branded building-progress screen so the
        // customer gets the loading bar even on an instant prepared claim. The
        // building screen polls to active (immediate for a claimed site) and
        // then AUTO-LOGS the owner into Live Edit via siteLiveEditLoginUrl(),
        // which sets both mw_ai_open=1 AND ai_build=<prompt> — so the site's own
        // AI agent opens and starts building from the description. (The old
        // direct aiBuildRedirectUrl() jump skipped the loading bar and, worse,
        // omitted mw_ai_open so the AI panel never opened.)
        $params = ['website' => $website->id];
        if ($aiPrompt !== '') {
            $params['ai_build'] = $aiPrompt;
        }

        return redirect()->route('saas.building', $params);
    }

    protected function templateOptions(): array
    {
        return TemplateCatalog::options();
    }

    /**
     * Plan choices as comparison cards for the branded form. 'free' always
     * leads; zero-price hosting plans are the same offer as 'free' (and would
     * show up as a confusing second "Free" row), so only PAID hosting plans are
     * added. When this returns a single card the view drops the chooser
     * entirely and just states that the site is free.
     *
     * @return array<int, array{key:string, name:string, price:string, period:string, note:string}>
     */
    protected function planCards(): array
    {
        $cards = [[
            'key' => 'free',
            'name' => __('Free'),
            'price' => __('Free'),
            'period' => '',
            'note' => __('Created instantly. No credit card.'),
        ]];

        $groupSku = (string) config('saaspanel.plan_group_sku', 'hosting');
        $plans = SubscriptionPlan::query()
            ->whereHas('group', fn ($q) => $q->where('sku', $groupSku))
            ->get();

        foreach ($plans as $plan) {
            $price = (float) ($plan->price ?? 0);
            if ($price <= 0) {
                continue;
            }

            $interval = trim((string) ($plan->billing_interval ?? ''));
            $cards[] = [
                'key' => (string) $plan->id,
                'name' => (string) $plan->name,
                'price' => function_exists('currency_format')
                    ? (string) currency_format($price)
                    : (currency_symbol() ?: '$') . number_format($price, 2),
                'period' => $interval !== '' ? '/ ' . __($interval) : '',
                'note' => trim(strip_tags((string) ($plan->description ?? ''))) ?: __('Continues to secure checkout.'),
            ];
        }

        return $cards;
    }

    /** 'free' + every active hosting-group plan, labelled with its price. */
    protected function planOptions(): array
    {
        $options = ['free' => __('Free')];

        $groupSku = (string) config('saaspanel.plan_group_sku', 'hosting');
        $plans = SubscriptionPlan::query()
            ->whereHas('group', fn ($q) => $q->where('sku', $groupSku))
            ->get();

        foreach ($plans as $plan) {
            $price = (float) ($plan->price ?? 0);
            $label = $plan->name . ($price > 0
                ? ' — ' . (currency_symbol() ?: '$') . number_format($price, 2)
                : ' — ' . __('Free'));
            $options[(string) $plan->id] = $label;
        }

        return $options;
    }

    protected function sanitize(string $raw): string
    {
        $s = strtolower(trim($raw));
        $s = preg_replace('/[^a-z0-9-]/', '-', $s);
        $s = trim(preg_replace('/-+/', '-', $s), '-');

        return $s;
    }

    public function render()
    {
        if (! Auth::check()) {
            return redirect()->route('saas.auth.login');
        }

        $meta = TemplateCatalog::all()[$this->template] ?? null;

        return view('saaspanel::livewire.create-site', [
            'planOptions' => $this->planOptions(),
            'planCards' => $this->planCards(),
            'templateDescription' => $meta['description'] ?? null,
            'baseDomain' => (string) config('saaspanel.base_domain'),
            'templateLabel' => $meta['label'] ?? $this->template,
            'templateTagline' => $meta['tagline'] ?? null,
            'templateAccent' => $meta['accent'] ?? null,
            'templatePreview' => TemplateCatalog::thumbUrl($this->template),
        ])->layout('saaspanel::layouts.app', ['title' => __('Create a website'), 'hideCreateCta' => true]);
    }
}
