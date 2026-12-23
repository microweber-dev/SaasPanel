<?php

namespace Modules\SaasPanel\Console\Commands;

use Illuminate\Console\Command;
use Modules\SaasPanel\Models\Website;
use Modules\SaasPanel\Services\WebsiteProvisioner;

/**
 * Advance connected custom domains from "pending" to "active" once the
 * customer's DNS points at us and the alias vhost is serving the site.
 *
 * Nothing else flips custom_domain_status, so this runs on a schedule
 * (every 10 minutes, registered in SaasPanelServiceProvider). Safe to run
 * by hand too:  php artisan saas:sync-custom-domains
 */
class SyncCustomDomainsCommand extends Command
{
    protected $signature = 'saas:sync-custom-domains {--id= : Only sync this website id}';

    protected $description = 'Flip pending custom domains to active once DNS + HTTP confirm they are live';

    public function handle(WebsiteProvisioner $provisioner): int
    {
        $query = Website::query()
            ->whereNotNull('custom_domain')
            ->where('custom_domain', '!=', '')
            ->where(function ($q) {
                $q->where('custom_domain_status', '!=', 'active')
                    ->orWhereNull('custom_domain_status');
            });

        if ($id = $this->option('id')) {
            $query->where('id', (int) $id);
        }

        $pending = $query->get();
        if ($pending->isEmpty()) {
            $this->info('No pending custom domains to sync.');

            return self::SUCCESS;
        }

        $activated = 0;
        foreach ($pending as $website) {
            if ($provisioner->syncCustomDomainStatus($website)) {
                $activated++;
                $this->info("Activated: {$website->custom_domain} (website #{$website->id})");
            } else {
                $this->line("Still pending: {$website->custom_domain} (website #{$website->id})");
            }
        }

        $this->info("Done. {$activated}/{$pending->count()} custom domain(s) activated.");

        return self::SUCCESS;
    }
}
