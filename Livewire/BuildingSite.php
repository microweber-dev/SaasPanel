<?php

namespace Modules\SaasPanel\Livewire;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Livewire\Component;
use Modules\SaasPanel\Models\Website;
use Modules\SaasPanel\Services\BuildProgress;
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

    /** Prepared-pool claim (infra already done) → show only the template phase. */
    public bool $prepared = false;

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
        // A CLAIMED prepared site has an OLD created_at (pool-build date); its
        // real build started at claim ≈ now, so start the clock now when
        // created_at is stale (>5 min) rather than flagging it "slow" instantly.
        $createdTs = $site->created_at ? (int) $site->created_at->getTimestamp() : time();
        $this->prepared = (time() - $createdTs) > 300;
        $this->startedAt = $this->prepared ? time() : $createdTs;
        $this->hydrateFrom($site);
    }

    /** True while building but past the usual window — drives the "taking longer" copy. */
    public function isSlow(): bool
    {
        return ! $this->isReady() && ! $this->isError() && $this->elapsed >= self::SLOW_AFTER_SECONDS;
    }

    /**
     * The staged checklist shown under the progress bar, from the shared
     * BuildProgress presenter so the initial render matches the live SSE stream.
     *
     * @return array<int, array{label:string, state:string}>
     */
    public function stages(): array
    {
        return BuildProgress::compute($this->status, $this->elapsed, $this->prepared)["stages"];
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

        // Delegate to the shared presenter so the server-rendered first paint
        // agrees with the live SSE stream (BuildStreamController) exactly.
        $p = BuildProgress::compute($this->status, $this->elapsed, $this->prepared);

        // An ERROR keeps the bar/checklist where they stalled (don't zero them).
        if ($this->status !== Website::STATUS_ERROR) {
            $this->percent = $p['percent'];
            $this->stage = $p['step'];
        }
        $this->phaseLabel = $p['phaseLabel'];
    }

    public function render()
    {
        if (! Auth::check()) {
            return redirect()->route('saas.auth.login');
        }

        // The SSE endpoint carries the AI build prompt (if any) so the site's own
        // AI agent starts from the customer's description on landing in Live Edit.
        $streamUrl = route('saas.building.stream', array_filter([
            'website' => $this->websiteId,
            'ai_build' => $this->aiPrompt !== '' ? $this->aiPrompt : null,
        ]));

        return view('saaspanel::livewire.building-site', [
            'templatePreview' => $this->templateName !== ''
                ? \Modules\SaasPanel\Support\TemplateCatalog::thumbUrl($this->templateName)
                : null,
            'streamUrl' => $streamUrl,
            // Just-in-time SSO routes (mint a fresh token on click) — the live
            // stream supplies pre-minted URLs, these are the no-stream fallback.
            'fallbackLiveEditUrl' => route('saas.site.liveedit', ['website' => $this->websiteId]),
            'fallbackAdminUrl' => route('saas.site.admin', ['website' => $this->websiteId]),
            'initialStages' => $this->stages(),
        ])
            ->layout('saaspanel::layouts.app', ['title' => __('Creating your website'), 'hideCreateCta' => true]);
    }
}
