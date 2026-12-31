<?php

namespace Modules\SaasPanel\Filament\Customer\Pages;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Modules\Billing\Models\SubscriptionPlan;
use Modules\Billing\Services\SubscriptionManager;
use Modules\SaasPanel\Models\Website;
use Modules\SaasPanel\Services\WebsiteProvisioner;

/**
 * Customer website-creation flow: pick a name, subdomain, template and plan.
 *
 *  - Free (no plan / a price-0 hosting plan)  -> provision immediately.
 *  - Paid hosting plan                        -> create a PENDING website
 *    carrying the chosen subdomain, then hand off to the billing checkout; the
 *    paid-order listener (ProvisionWebsiteOnOrderPaid) finishes provisioning.
 *
 * Lives in the `profile` panel (any authenticated user).
 */
class CreateWebsite extends Page implements HasForms
{
    use InteractsWithForms;

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-plus-circle';
    protected string $view = 'saaspanel::filament.customer.pages.create-website';
    protected static ?int $navigationSort = 21;

    public ?array $data = [];

    public function getTitle(): string
    {
        return __('Create a website');
    }

    public static function getNavigationLabel(): string
    {
        return __('Create a website');
    }

    public static function getNavigationGroup(): ?string
    {
        return __('Websites');
    }

    public static function shouldRegisterNavigation(): bool
    {
        return self::saasEnabled();
    }

    public static function canAccess(): bool
    {
        return self::saasEnabled();
    }

    /** Only available on a hub install (one where `websites` is migrated). */
    protected static function saasEnabled(): bool
    {
        return auth()->check() && \Illuminate\Support\Facades\Schema::hasTable('websites');
    }

    public function mount(): void
    {
        $options = $this->templateOptions();

        // A template chosen on the public gallery arrives either as a ?template=
        // query param or in the session (set by the /start-website entry so the
        // choice survives the login/register round-trip). Preselect it when valid.
        $requested = (string) (request()->query('template') ?: session('saas_start_template', ''));
        session()->forget('saas_start_template');
        $template = isset($options[$requested])
            ? $requested
            : (string) (config('saaspanel.defaults.template') ?: 'Bootstrap');

        // Pre-fill a name + a free, available address (same as the branded
        // funnel) so the form can be submitted as-is. Everything stays editable.
        $label = (string) (\Modules\SaasPanel\Support\TemplateCatalog::all()[$template]['label'] ?? $template);
        $seed = $template === 'Base' ? 'my-site' : $label;

        $this->form->fill([
            'name' => $template === 'Base' ? __('My website') : $label,
            'subdomain' => $this->generateAvailableSubdomain($seed),
            'template' => $template,
            'plan' => 'free',
        ]);
    }

    /** A free, currently-available subdomain: slug of the seed + a short random suffix. */
    protected function generateAvailableSubdomain(string $seed): string
    {
        $base = trim(substr($this->sanitize($seed), 0, 24), '-') ?: 'my-site';
        $baseDomain = (string) config('saaspanel.base_domain');

        for ($i = 0; $i < 25; $i++) {
            $candidate = $base . '-' . random_int(1000, 9999);
            if (! Website::query()->where('domain', $candidate . '.' . $baseDomain)->exists()) {
                return $candidate;
            }
        }

        return $base . '-' . substr(md5(uniqid('', true)), 0, 6);
    }

    public function form(Schema $schema): Schema
    {
        $planOptions = $this->planOptions();

        return $schema
            ->components([
                Section::make(__('Name and address'))
                    ->description(__('Filled in for you — change them if you like. You can rename the site or connect your own domain any time.'))
                    ->schema([
                        TextInput::make('name')
                            ->label(__('Website name'))
                            ->maxLength(191)
                            ->placeholder(__('e.g. Bella Pizza')),
                        TextInput::make('subdomain')
                            ->label(__('Web address'))
                            ->required()
                            ->maxLength(63)
                            ->suffix('.' . (string) config('saaspanel.base_domain'))
                            ->helperText(__('Lowercase letters, numbers and dashes. Free, with HTTPS.'))
                            ->rule('regex:/^[a-z0-9][a-z0-9-]*[a-z0-9]$/')
                            ->validationMessages([
                                'regex' => __('Use at least 2 characters: lowercase letters, numbers and dashes.'),
                            ])
                            ->extraInputAttributes(['style' => 'text-transform:lowercase', 'autocapitalize' => 'none', 'spellcheck' => 'false'])
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn ($state, callable $set) => $set('subdomain', $this->sanitize((string) $state))),
                    ])
                    ->columns(['md' => 2]),
                Section::make(__('Template'))
                    ->description(__('Your starting design, with ready-made pages. Everything can be changed later.'))
                    ->schema([
                        Select::make('template')
                            ->label(__('Template'))
                            ->options($this->templateOptions())
                            ->required()
                            ->searchable()
                            ->selectablePlaceholder(false)
                            ->native(false),
                        // Only worth asking when there is a real choice: with
                        // just the free plan available the field is hidden and
                        // 'free' is submitted.
                        Select::make('plan')
                            ->label(__('Plan'))
                            ->options($planOptions)
                            ->default('free')
                            ->required()
                            ->selectablePlaceholder(false)
                            ->native(false)
                            ->visible(count($planOptions) > 1)
                            ->helperText(__('Free is created instantly. Paid plans continue to secure checkout.')),
                    ])
                    ->columns(['md' => count($planOptions) > 1 ? 2 : 1]),
                Section::make(__('Build it with AI (optional)'))
                    ->description(__('Describe your website and the AI assistant builds the pages when the editor opens. Leave empty to start from the template as it is.'))
                    ->schema([
                        Textarea::make('ai_prompt')
                            ->label(__('Describe your website'))
                            ->placeholder(__('e.g. a cozy pizza restaurant in Chicago with a menu, gallery and contact page'))
                            ->rows(3)
                            ->maxLength(1000),
                    ])
                    ->collapsible(),
            ])
            ->statePath('data');
    }

    /**
     * Templates a customer may start from. Keys are the template folder names
     * passed to the Virtualmin install API (`template_name`).
     */
    protected function templateOptions(): array
    {
        return \Modules\SaasPanel\Support\TemplateCatalog::options();
    }

    /**
     * 'free' + every active hosting-group plan, labelled with its price.
     */
    protected function planOptions(): array
    {
        $options = ['free' => __('Free')];

        $groupSku = (string) config('saaspanel.plan_group_sku', 'hosting');
        $plans = SubscriptionPlan::query()
            ->whereHas('group', fn ($q) => $q->where('sku', $groupSku))
            ->get();

        foreach ($plans as $plan) {
            $price = (float) ($plan->price ?? 0);
            // A zero-price hosting plan is the same offer as 'free' — listing it
            // would show the customer two indistinguishable "Free" choices.
            if ($price <= 0) {
                continue;
            }

            $formatted = function_exists('currency_format')
                ? (string) currency_format($price)
                : (currency_symbol() ?: '$') . number_format($price, 2);
            $options[(string) $plan->id] = $plan->name . ' — ' . $formatted;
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

    public function create()
    {
        $data = $this->form->getState();

        $user = Auth::user();
        if (! $user) {
            return redirect()->route('login');
        }

        $subdomain = $this->sanitize((string) ($data['subdomain'] ?? ''));
        if ($subdomain === '') {
            Notification::make()->title(__('Please enter a valid address.'))->danger()->send();

            return null;
        }

        $baseDomain = (string) config('saaspanel.base_domain');
        $fqdn = $subdomain . '.' . $baseDomain;
        if (Website::query()->where('domain', $fqdn)->exists()) {
            // Field-level error (stays next to the input) rather than a toast
            // that disappears while the customer is still fixing the address.
            $this->addError('data.subdomain', __('That address is taken. Please choose a different address.'));

            return null;
        }

        $overrides = [
            'name' => $data['name'] ?: $subdomain,
            'template' => (string) ($data['template'] ?? 'Bootstrap'),
        ];

        $provisioner = app(WebsiteProvisioner::class);
        $planKey = (string) ($data['plan'] ?? 'free');

        $aiPrompt = trim((string) ($data['ai_prompt'] ?? ''));

        // No subscription plan selected: hand out a ready prepared site when one
        // exists (instant, already active) — otherwise non-blocking async
        // provision + hand off to the build-progress screen.
        if ($planKey === 'free' || $planKey === '') {
            $website = $provisioner->provisionForCustomer(array_merge([
                'subdomain' => $subdomain,
                'user_id' => $user->id,
            ], $overrides));

            return $this->finishImmediate($website, $aiPrompt);
        }

        $plan = SubscriptionPlan::find($planKey);
        if (! $plan || ! $provisioner->isHostingPlan($plan)) {
            Notification::make()->title(__('Invalid plan selected.'))->danger()->send();

            return null;
        }

        $result = $provisioner->provisionForPlan($user, $plan, $subdomain, $overrides);

        // Free hosting plan -> already provisioned.
        if (empty($result['requires_payment'])) {
            return $this->finishImmediate($result['website']);
        }

        // Paid plan -> hand off to checkout. The pending website already carries
        // the subdomain; ProvisionWebsiteOnOrderPaid finishes it after payment.
        $swap = (new SubscriptionManager())->subscribeToPlan($plan->sku, url()->current());
        if (is_object($swap) && method_exists($swap, 'toArray')) {
            $arr = $swap->toArray();
            if (! empty($arr['url'])) {
                return redirect($arr['url']);
            }
        }

        Notification::make()
            ->title(__('Website reserved'))
            ->body(__('Complete your subscription to finish creating your website.'))
            ->success()
            ->send();

        return redirect(MyWebsites::getUrl());
    }

    protected function finishImmediate(Website $website, string $aiPrompt = '')
    {
        if ($website->status === Website::STATUS_ERROR) {
            Notification::make()
                ->title(__('Could not create the website'))
                ->body($website->error_message ?: __('Provisioning failed. Please try again or contact support.'))
                ->danger()
                ->persistent()
                ->send();

            return redirect(MyWebsites::getUrl());
        }

        // AI build requested. The branded building screen owns the AI hand-off: it waits for the
        // site to be active, then SSOs into Live Edit with the prompt in the
        // param the editor actually reads (and opens the AI chat). The direct
        // aiBuildRedirectUrl() jump below predates that and is kept only as a
        // fallback for installs without the branded route.
        if ($aiPrompt !== '') {
            if (\Illuminate\Support\Facades\Route::has('saas.building')) {
                return redirect()->route('saas.building', ['website' => $website->id, 'ai_build' => $aiPrompt]);
            }

            $url = $this->aiBuildRedirectUrl($website, $aiPrompt);
            if ($url) {
                return redirect($url);
            }
        }

        // Hand off to the branded build-progress screen, which polls the
        // provisioning status client-side and reveals "Open site" / "Log in to
        // admin" the moment the install is reachable.
        return redirect(BuildingWebsite::getUrl(['website' => $website->id]));
    }

    /**
     * One-click SSO URL into the new site's Live Edit, carrying the AI build
     * prompt. Mints a login token via the plugin, then appends a same-site
     * redirect to /admin/live-edit?ai_build=<prompt> (honoured by the site's
     * LoginWithToken controller). Returns null if the token can't be minted.
     */
    protected function aiBuildRedirectUrl(Website $website, string $aiPrompt): ?string
    {
        $loginUrl = app(\Modules\SaasPanel\Services\VirtualminApiClient::class)
            ->siteAdminLoginUrl($website->domain);
        if (! $loginUrl) {
            return null;
        }

        // Relative same-site path: the tenant's login_with_secret_key handler
        // only honours a '/'-prefixed (or same-host) redirect, and a relative
        // path sidesteps any host/proxy mismatch on the absolute-URL check.
        $target = '/admin/live-edit?ai_build=' . rawurlencode($aiPrompt);
        $sep = str_contains($loginUrl, '?') ? '&' : '?';

        return $loginUrl . $sep . 'redirect=' . rawurlencode($target);
    }
}
