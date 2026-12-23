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

        return view('saaspanel::livewire.projects', [
            'websites' => $websites,
            'hasBuilding' => $hasBuilding,
            'adminUrlFor' => fn (Website $w) => $provisioner->siteLoginUrl($w),
        ])->layout('saaspanel::layouts.app', ['title' => __('My websites')]);
    }
}
