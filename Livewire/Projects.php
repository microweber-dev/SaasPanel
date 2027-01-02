<?php

namespace Modules\SaasPanel\Livewire;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Livewire\Component;
use Modules\SaasPanel\Models\Website;
use Modules\SaasPanel\Services\WebsiteProvisioner;

/**
 * Custom-branded "Projects" dashboard (route /projects) — the signed-in
 * customer's home, mirroring the original microweber.com projects screen.
 *
 * Presentational wrapper over the same Website model + WebsiteProvisioner the
 * Filament `My Websites` page uses; it just renders them in the SaaS brand
 * (purple/pink, Inter) instead of the admin chrome. No new data ownership.
 */
class Projects extends Component
{
    /** Id of the site whose "Connect a domain" modal is open (null = closed). */
    public ?int $connectWebsiteId = null;

    public string $customDomain = '';

    public ?string $connectMessage = null;

    public bool $connectOk = false;

    /** Id of the site whose "Delete website" confirm modal is open (null = closed). */
    public ?int $deleteWebsiteId = null;

    public ?string $deleteError = null;

    /**
     * Back-compat with the OLD microweber.com create URLs the ported marketing
     * still links (/projects?newSite=1&templateIdOld=<id>): a create-style link
     * is sent to the template gallery to pick a provisionable template.
     */
    public function mount(Request $request)
    {
        if ($request->boolean('newSite')
            || $request->has('templateIdOld')
            || $request->has('templateId')) {
            return redirect()->route('saas.create.gallery');
        }

        if (! Auth::check()) {
            return redirect()->route('saas.auth.login');
        }
    }

    /** Re-pull status for any still-building site (driven by wire:poll). */
    public function refreshBuilding(): void
    {
        if (! $this->guardReady()) {
            return;
        }

        $provisioner = app(WebsiteProvisioner::class);
        foreach ($this->websitesQuery()->get() as $site) {
            if (in_array($site->status, [Website::STATUS_BUILDING, Website::STATUS_PENDING], true)) {
                $provisioner->refreshStatus($site);
            }
        }
    }

    /** Manual per-site status refresh (building / error recovery). */
    public function refresh(int $id): void
    {
        if (! $this->guardReady()) {
            return;
        }

        $site = $this->websitesQuery()->whereKey($id)->first();
        if ($site) {
            app(WebsiteProvisioner::class)->refreshStatus($site);
        }
    }

    /** Open the "Connect a domain" modal for an owned, active site. */
    public function openConnect(int $id): void
    {
        $this->resetConnectState();
        $site = $this->guardReady() ? $this->websitesQuery()->whereKey($id)->first() : null;
        if ($site && $site->isActive()) {
            $this->connectWebsiteId = $id;
            $this->customDomain = (string) ($site->custom_domain ?? '');
        }
    }

    public function closeConnect(): void
    {
        $this->resetConnectState();
    }

    protected function resetConnectState(): void
    {
        $this->connectWebsiteId = null;
        $this->customDomain = '';
        $this->connectMessage = null;
        $this->connectOk = false;
    }

    /** Submit the custom domain → Virtualmin alias via the provisioner. */
    public function connectDomain(): void
    {
        if (! $this->guardReady() || $this->connectWebsiteId === null) {
            return;
        }

        $site = $this->websitesQuery()->whereKey($this->connectWebsiteId)->first();
        if (! $site) {
            $this->resetConnectState();
            return;
        }

        $result = app(WebsiteProvisioner::class)->connectCustomDomain($site, $this->customDomain);
        $this->connectOk = (bool) $result['ok'];
        $this->connectMessage = (string) $result['message'];
    }

    /** Open the destructive "Delete website" confirm for an owned site. */
    public function openDelete(int $id): void
    {
        $this->deleteError = null;
        $site = $this->guardReady() ? $this->websitesQuery()->whereKey($id)->first() : null;
        $this->deleteWebsiteId = $site ? $id : null;
    }

    public function closeDelete(): void
    {
        $this->deleteWebsiteId = null;
        $this->deleteError = null;
    }

    /**
     * Permanently delete an owned website: destroy the Virtualmin domain on the
     * manager (best-effort) and remove the local row. Ownership is re-checked
     * against the signed-in user, so one customer can never delete another's
     * site. The row is removed only after the remote delete is accepted; if the
     * manager refuses, the row stays and an error is shown.
     */
    public function deleteWebsite(int $id): void
    {
        if (! $this->guardReady()) {
            return;
        }

        $site = $this->websitesQuery()->whereKey($id)->first();
        if (! $site) {
            $this->closeDelete();
            return;
        }

        $this->deleteError = null;

        // Destroy the remote Virtualmin domain first. A building/failed site may
        // have no remote domain yet — treat "not found" as already gone so the
        // local row can still be cleaned up.
        $removed = true;
        try {
            if ($site->domain) {
                $removed = app(\Modules\SaasPanel\Services\VirtualminApiClient::class)
                    ->deleteDomain((string) $site->domain);
            }
        } catch (\Throwable $e) {
            $removed = false;
        }

        if (! $removed && $site->isActive()) {
            // Only block on an ACTIVE site — for building/error rows the remote
            // may legitimately not exist, so allow the local cleanup to proceed.
            $this->deleteError = __('We could not remove this website right now. Please try again in a moment.');
            return;
        }

        $site->delete();
        $this->closeDelete();
        session()->flash('mwc_notice', __('Website deleted.'));
    }

    protected function websitesQuery()
    {
        return Website::query()
            ->where('user_id', (int) Auth::id())
            ->orderByDesc('created_at');
    }

    protected function guardReady(): bool
    {
        return Auth::check() && Schema::hasTable('websites');
    }

    public function render()
    {
        // Guests have no projects — send them to the branded sign-in.
        if (! Auth::check()) {
            return redirect()->route('saas.auth.login');
        }

        $websites = Schema::hasTable('websites')
            ? $this->websitesQuery()->get()
            : collect();

        $provisioner = app(WebsiteProvisioner::class);
        $hasBuilding = $websites->contains(
            fn (Website $w) => in_array($w->status, [Website::STATUS_BUILDING, Website::STATUS_PENDING], true)
        );

        // Server IP for the custom-domain A-record instructions: resolve the
        // SaaS base domain (sites.microweber.page). Best-effort — fall back to a
        // "point it at your site" hint if resolution is unavailable.
        $baseDomain = (string) config('saaspanel.base_domain', '');
        $serverIp = null;
        if ($baseDomain !== '') {
            $resolved = @gethostbyname($baseDomain);
            if ($resolved && $resolved !== $baseDomain && filter_var($resolved, FILTER_VALIDATE_IP)) {
                $serverIp = $resolved;
            }
        }

        $connectSite = $this->connectWebsiteId
            ? $websites->firstWhere('id', $this->connectWebsiteId)
            : null;

        $deleteSite = $this->deleteWebsiteId
            ? $websites->firstWhere('id', $this->deleteWebsiteId)
            : null;

        return view('saaspanel::livewire.projects', [
            'websites' => $websites,
            'hasBuilding' => $hasBuilding,
            // SEPARATE token mints per destination (tokens may be single-use):
            // Live Edit is the primary one-click SSO; Admin is the plain /admin SSO.
            'liveEditUrlFor' => fn (Website $w) => $provisioner->siteLiveEditLoginUrl($w),
            'adminUrlFor' => fn (Website $w) => $provisioner->siteLoginUrl($w),
            'connectSite' => $connectSite,
            'deleteSite' => $deleteSite,
            'serverIp' => $serverIp,
        ])->layout('saaspanel::layouts.app', ['title' => __('My websites')]);
    }
}
