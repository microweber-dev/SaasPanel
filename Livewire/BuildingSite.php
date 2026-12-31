<?php

namespace Modules\SaasPanel\Livewire;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Livewire\Component;
use Modules\SaasPanel\Models\Website;
use Modules\SaasPanel\Services\WebsiteProvisioner;

/**
 * Custom-branded "building your website" progress screen (route /building/{website}).
 *
 * The brand-chrome sibling of the Filament BuildingWebsite page: same
 * probe/poll pattern (wire:poll re-probes the remote install via
 * WebsiteProvisioner::refreshStatus and flips building → active when the
 * tenant is reachable), but rendered in the SaaS brand (purple/pink, Inter —
 * saaspanel::layouts.app) instead of the Filament admin shell.
 *
 * It presents reassuring, staged phase copy (the remote install exposes no
 * fine-grained steps) and, the moment the site is active, AUTO-LOGS the owner
 * straight into the new site's Live Edit via a one-click SSO redirect.
 *
 * Owner-guarded: a website that does not belong to the signed-in user bounces
 * to the branded /projects dashboard.
 */
class BuildingSite extends Component
{
    /** Source of truth across poll round-trips. */
    public int $websiteId = 0;

    // Flat scalar view state (trivial Livewire re-hydration).
    public string $siteName = '';
    public string $domain = '';
    public ?string $publicUrl = null;
    public string $status = Website::STATUS_BUILDING;
    public ?string $errorMessage = null;
    public int $polls = 0;
    public string $templateName = '';

    /** SSO URLs, minted server-side once the site becomes active. */
    public ?string $liveEditUrl = null;
    public ?string $adminUrl = null;

    /**
     * Optional AI build prompt carried from the create form (async-fallback
     * path). Appended to the Live Edit SSO redirect once the site is active, so
     * the site's own AI agent starts building from the customer's description.
     */
    public string $aiPrompt = '';

    // Derived progress presentation.
    public int $percent = 8;
    public string $phaseLabel = '';

    /** Unix time the current build attempt started (site creation, or the last retry). */
    public int $startedAt = 0;

    /** Seconds since $startedAt, recomputed on every poll. */
    public int $elapsed = 0;

    /** Index (0-based) of the build stage shown as "in progress"; 4 = all done. */
    public int $stage = 0;

    /** After this many seconds we say so honestly instead of pretending it's nearly done. */
    public const SLOW_AFTER_SECONDS = 150;

    public function mount($website)
    {
        $id = (int) (is_object($website) ? $website->id : $website);
        $site = $this->resolveOwnedSite($id);

        // Owner guard: unknown / not-yours → branded projects dashboard.
        if (! $site) {
            return redirect()->route('saas.projects');
        }

        // Carry the AI build prompt forwarded by the create form (only present
        // on the async-fallback path where the site was not instantly active).
        $this->aiPrompt = trim((string) request()->query('ai_build', ''));

        $this->websiteId = $site->id;
        $this->startedAt = $site->created_at ? (int) $site->created_at->getTimestamp() : time();
        $this->hydrateFrom($site);
    }

    /** True while building but past the usual window — drives the "taking longer" copy. */
    public function isSlow(): bool
    {
        return ! $this->isReady() && ! $this->isError() && $this->elapsed >= self::SLOW_AFTER_SECONDS;
    }

    /**
     * The staged checklist shown under the progress bar. The remote install
     * reports only building / active, so stages advance on elapsed time; the
     * last one is only ever marked done when the site is genuinely active.
     *
     * @return array<int, array{label:string, state:string}>
     */
    public function stages(): array
    {
        $labels = [
            __('Reserving your web address'),
            __('Setting up secure hosting'),
            __('Installing Microweber'),
            __('Adding your template and pages'),
        ];

        $out = [];
        foreach ($labels as $i => $label) {
            $out[] = [
                'label' => $label,
                'state' => $i < $this->stage ? 'done' : ($i === $this->stage ? 'current' : 'todo'),
            ];
        }

        return $out;
    }

    /**
     * Driven by wire:poll — re-probe the remote install, advance the displayed
     * progress and recompute the phase. Polling stops (view drops wire:poll)
     * once the site is active or has errored.
     */
    public function tick(): void
    {
        $site = $this->resolveOwnedSite($this->websiteId);
        if (! $site) {
            return;
        }

        $this->polls++;

        if (! $site->isActive() && $site->status !== Website::STATUS_ERROR) {
            app(WebsiteProvisioner::class)->refreshStatus($site);
            $site->refresh();
        }

        $this->hydrateFrom($site);
    }

    public function isReady(): bool
    {
        return $this->status === Website::STATUS_ACTIVE;
    }

    public function isError(): bool
    {
        return $this->status === Website::STATUS_ERROR;
    }

    /** Retry a failed build by re-firing provisioning, then re-probe. */
    public function retry(): void
    {
        $site = $this->resolveOwnedSite($this->websiteId);
        if (! $site) {
            return;
        }

        $this->polls = 0;
        $this->startedAt = time();
        app(WebsiteProvisioner::class)->startProvision($site);
        $site->refresh();
        $this->hydrateFrom($site);
    }

    protected function resolveOwnedSite(int $id): ?Website
    {
        if ($id <= 0 || ! Auth::check() || ! Schema::hasTable('websites')) {
            return null;
        }

        return Website::query()
            ->where('id', $id)
            ->where('user_id', (int) Auth::id())
            ->first();
    }

    protected function hydrateFrom(Website $site): void
    {
        $this->siteName = (string) ($site->name ?: $site->free_domain_name ?: $site->domain);
        $this->domain = (string) $site->domain;
        $this->status = (string) $site->status;
        $this->publicUrl = $site->public_url;
        $this->errorMessage = $site->error_message ?: null;
        $this->templateName = (string) ($site->template_name ?? '');

        // Mint the SSO URLs once, the moment the site is active. Live Edit and
        // Admin get SEPARATE mints (tokens may be single-use).
        if ($site->isActive() && $this->liveEditUrl === null) {
            $provisioner = app(WebsiteProvisioner::class);
            $this->liveEditUrl = $provisioner->siteLiveEditLoginUrl($site, true, $this->aiPrompt);
            $this->adminUrl = $provisioner->siteLoginUrl($site);
        }

        $this->computePhase();
    }

    /**
     * Map the (coarse) remote status to reassuring staged copy + a percentage.
     * While still building we ramp the displayed % on each poll tick but cap it
     * below 95% until the install is genuinely active, so the bar never claims
     * "done" before it is.
     */
    protected function computePhase(): void
    {
        $this->elapsed = max(0, time() - ($this->startedAt ?: time()));

        switch ($this->status) {
            case Website::STATUS_ACTIVE:
                $this->percent = 100;
                $this->stage = 4;
                $this->phaseLabel = __('Ready!');
                break;

            case Website::STATUS_ERROR:
                $this->phaseLabel = __('Something went wrong');
                // Leave the bar + checklist where they stalled.
                break;

            case Website::STATUS_PENDING:
                $this->percent = 8;
                $this->stage = 0;
                $this->phaseLabel = __('Reserving your web address');
                break;

            case Website::STATUS_BUILDING:
            default:
                // Ease towards (never reaching) 94% on elapsed time — a typical
                // build is ~60-90s — so the bar keeps moving, survives a page
                // reload, and never claims "done" before the site is active.
                $this->percent = (int) min(94, 12 + round(82 * (1 - exp(-$this->elapsed / 45))));
                $this->stage = $this->elapsed < 15 ? 1 : ($this->elapsed < 50 ? 2 : 3);
                $this->phaseLabel = $this->stages()[$this->stage]['label'];
                break;
        }
    }

    public function render()
    {
        if (! Auth::check()) {
            return redirect()->route('saas.auth.login');
        }

        return view('saaspanel::livewire.building-site', [
            'templatePreview' => $this->templateName !== ''
                ? \Modules\SaasPanel\Support\TemplateCatalog::thumbUrl($this->templateName)
                : null,
        ])
            ->layout('saaspanel::layouts.app', ['title' => __('Creating your website'), 'hideCreateCta' => true]);
    }
}
