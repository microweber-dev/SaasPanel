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
    public int $polls = 0;

    public function mount(): void
    {
        abort_unless(self::saasEnabled(), 404);

        $site = $this->resolveSite((int) (request()->query('website') ?: $this->website));
        abort_unless($site, 404);

        $this->website = $site->id;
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

        if (! $site->isActive()) {
            app(WebsiteProvisioner::class)->refreshStatus($site);
            $site->refresh();
        }

        $this->hydrateFrom($site);
    }

    public function isReady(): bool
    {
        return $this->status === Website::STATUS_ACTIVE;
    }

    /** Stop hammering the host if the build is unusually slow (~2 min). */
    public function isSlow(): bool
    {
        return ! $this->isReady() && $this->polls >= 24;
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

        if ($site->isActive() && ! $this->loginUrl) {
            $this->loginUrl = app(WebsiteProvisioner::class)->siteLoginUrl($site);
        }
    }
}
