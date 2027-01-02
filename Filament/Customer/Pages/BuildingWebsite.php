<?php

namespace Modules\SaasPanel\Filament\Customer\Pages;

use Filament\Pages\Page;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Modules\SaasPanel\Models\Website;
use Modules\SaasPanel\Services\WebsiteProvisioner;

/**
 * Full-screen "Building your website…" progress screen shown right after a
 * free/instant create. Provisioning is fired asynchronously (the create-domain
 * call returns before the install is web-reachable), so this page polls the
 * status client-side (wire:poll) and reveals the "Open site" / "Log in to
 * admin" actions the moment the install flips to active.
 *
 * Hidden from navigation; reached only via a ?website=<id> redirect. Lives in
 * the `profile` panel and is scoped to the site's owner.
 */
class BuildingWebsite extends Page
{
    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-rocket-launch';
    protected string $view = 'saaspanel::filament.customer.pages.building-website';

    /** Source of truth across poll round-trips. */
    public ?int $website = null;

    // Scalar view state (kept flat so Livewire re-hydration is trivial).
    public string $siteName = '';
    public string $domain = '';
    public string $status = Website::STATUS_BUILDING;
    public ?string $publicUrl = null;
    public ?string $loginUrl = null;
    public ?string $errorMessage = null;
    public int $polls = 0;

    /** Unix time the build started (site creation) — progress is derived from it. */
    public int $startedAt = 0;

    /** Prepared-pool claim (infra already done) → show only the template phase. */
    public bool $prepared = false;

    public function mount(): void
    {
        abort_unless(self::saasEnabled(), 404);

        $site = $this->resolveSite((int) (request()->query('website') ?: $this->website));
        abort_unless($site, 404);

        $this->website = $site->id;
        // A claimed prepared site carries a stale pool-build created_at; its real
        // work (template import) started at claim ≈ now — start the clock now.
        $createdTs = $site->created_at ? (int) $site->created_at->getTimestamp() : time();
        $this->prepared = \Modules\SaasPanel\Services\BuildProgress::isPreparedClaim($site);
        $this->startedAt = $this->prepared ? time() : $createdTs;
        $this->hydrateFrom($site);
    }

    public static function shouldRegisterNavigation(): bool
    {
        return false;
    }

    public static function canAccess(): bool
    {
        return self::saasEnabled();
    }

    protected static function saasEnabled(): bool
    {
        return auth()->check() && Schema::hasTable('websites');
    }

    public function getTitle(): string
    {
        // Neutral heading: the page body carries the adaptive building/ready
        // message, so a fixed "Building…" heading here would contradict the
        // "ready" state once provisioning finishes.
        return __('Your new website');
    }

    /** Called by wire:poll until the site is ready (then polling stops). */
    public function poll(): void
    {
        $site = $this->resolveSite((int) $this->website);
        if (! $site) {
            return;
        }

        $this->polls++;

        // While an instantly-claimed site is still applying its template in the
        // background (TEMPLATING), DON'T reconcile from the host — the remote
        // install is already "active", so refreshStatus would flip the row to
        // active and declare the site ready before its content is in. Hold off
        // until the background apply flips the row itself. Fallback: after ~10
        // polls (well past the ~10s apply) reconcile anyway, so a dead/aborted
        // background apply can never strand the customer on this screen.
        $templating = $site->status === Website::STATUS_TEMPLATING && $this->polls <= 10;

        if (! $site->isActive() && $site->status !== Website::STATUS_ERROR && ! $templating) {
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

    /** Stop hammering the host if the build is unusually slow (~2 min). */
    public function isSlow(): bool
    {
        return ! $this->isReady() && ! $this->isError() && $this->polls >= 24;
    }

    /**
     * Displayed progress: eases towards (never reaching) 94% on elapsed time —
     * a typical build is ~60-90s — so the bar keeps moving, survives a reload
     * and never claims "done" before the site is genuinely active.
     */
    public function percent(): int
    {
        $elapsed = max(0, time() - ($this->startedAt ?: time()));

        return \Modules\SaasPanel\Services\BuildProgress::compute($this->status, $elapsed, $this->prepared)['percent'];
    }

    /**
     * Staged checklist under the bar — delegated to the shared BuildProgress
     * presenter so it matches the branded screen + the SSE stream, and a
     * prepared-pool claim shows only the template phase (no pre-checked infra
     * steps that pin the bar near 75%).
     *
     * @return array<int, array{label:string, state:string}>
     */
    public function stages(): array
    {
        $elapsed = max(0, time() - ($this->startedAt ?: time()));

        return \Modules\SaasPanel\Services\BuildProgress::compute($this->status, $elapsed, $this->prepared)['stages'];
    }

    /** Just-in-time SSO into the new site's Live Edit (fresh token minted on click). */
    public function editUrl(): ?string
    {
        return \Illuminate\Support\Facades\Route::has('saas.site.liveedit')
            ? route('saas.site.liveedit', ['website' => (int) $this->website])
            : null;
    }

    /** Where "Try again" lives (the branded setup screen re-fires provisioning). */
    public function retryUrl(): ?string
    {
        return \Illuminate\Support\Facades\Route::has('saas.building')
            ? route('saas.building', ['website' => (int) $this->website])
            : null;
    }

    public function myWebsitesUrl(): string
    {
        // Prefer the custom-branded projects dashboard; fall back to the
        // Filament page if the SaaS route isn't registered on this install.
        return \Illuminate\Support\Facades\Route::has('saas.projects')
            ? route('saas.projects')
            : MyWebsites::getUrl();
    }

    protected function resolveSite(int $id): ?Website
    {
        if ($id <= 0) {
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

        if ($site->isActive() && ! $this->loginUrl) {
            $this->loginUrl = app(WebsiteProvisioner::class)->siteLoginUrl($site);
        }
    }
}
