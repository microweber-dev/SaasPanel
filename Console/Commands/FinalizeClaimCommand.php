<?php

namespace Modules\SaasPanel\Console\Commands;

use Illuminate\Console\Command;
use Modules\SaasPanel\Models\Website;
use Modules\SaasPanel\Services\WebsiteProvisioner;

/**
 * Finish an instantly-claimed prepared site: import the chosen template's
 * content onto the (blank) pool site, then flip it ACTIVE.
 *
 * Launched DETACHED (setsid nohup … &) by WebsiteProvisioner::claimPrepared so
 * the customer-facing create request returns instantly instead of blocking on
 * the slow manager→tenant content import. The branded build-progress screen
 * (SSE) observes the resulting TEMPLATING → ACTIVE flip live.
 */
class FinalizeClaimCommand extends Command
{
    protected $signature = 'saas:finalize-claim {website : The Website id to finalize} {--template= : Override template name} {--language= : Override language}';

    protected $description = 'Finish an instantly-claimed prepared site (import template content, then activate). Run detached by the create flow.';

    public function handle(WebsiteProvisioner $provisioner): int
    {
        $site = Website::find((int) $this->argument('website'));
        if (! $site) {
            $this->error('Website not found: ' . $this->argument('website'));

            return self::FAILURE;
        }

        $provisioner->finalizeClaim(
            $site,
            $this->option('template') ?: null,
            $this->option('language') ?: null
        );

        $this->info('Finalized claim for website ' . $site->id . ' (' . $site->domain . ').');

        return self::SUCCESS;
    }
}
