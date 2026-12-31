<?php

namespace Modules\SaasPanel\Console\Commands;

use Illuminate\Console\Command;
use Modules\SaasPanel\Models\Website;
use Modules\SaasPanel\Services\WebsiteProvisioner;

/**
 * Reconcile sites stuck in "building" → "active".
 *
 * A site becomes active when WebsiteProvisioner::refreshStatus re-probes the
 * remote install and sees it ready. Normally the BuildingSite livewire screen
 * drives that via wire:poll while the customer watches the progress bar — but
 * if the customer closes the tab, or the Virtualmin build outlasts the time
 * they wait, nothing flips the row and the site is stuck "building" forever
 * (the loading bar never completes, the My Websites card never gets its Open
 * CTA). This scheduled reconciler (every minute, registered in
 * SaasPanelServiceProvider) is the server-side safety net. Safe to run by hand:
 *   php artisan saas:sync-building
 */
class SyncBuildingSitesCommand extends Command
{
    protected $signature = 'saas:sync-building {--id= : Only sync this website id}';

    protected $description = 'Flip sites stuck in building → active by re-probing the remote install';

    public function handle(WebsiteProvisioner $provisioner): int
    {
        $query = Website::query()
            ->whereIn('status', [Website::STATUS_BUILDING, Website::STATUS_PENDING]);

        if ($id = $this->option('id')) {
            $query->where('id', (int) $id);
        }

        $pending = $query->get();
        if ($pending->isEmpty()) {
            $this->info('No building sites to reconcile.');

            return self::SUCCESS;
        }

        $activated = 0;
        foreach ($pending as $website) {
            if (empty($website->domain)) {
                continue;
            }
            $provisioner->refreshStatus($website);
            $website->refresh();
            if ($website->isActive()) {
                $activated++;
                $this->info("Active: {$website->domain} (website #{$website->id})");
            } else {
                $this->line("Still {$website->status}: {$website->domain} (website #{$website->id})");
            }
        }

        $this->info("Done. {$activated}/{$pending->count()} site(s) now active.");

        return self::SUCCESS;
    }
}
