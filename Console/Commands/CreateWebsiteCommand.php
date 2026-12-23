<?php

namespace Modules\SaasPanel\Console\Commands;

use Illuminate\Console\Command;
use Modules\SaasPanel\Services\WebsiteProvisioner;

/**
 * CLI entry point to provision a SaaS website end-to-end (for testing the
 * create-a-site flow against the external Virtualmin host).
 *
 * Example:
 *   php artisan saas:create-website demo-store --template=Beauty --db=mysql
 */
class CreateWebsiteCommand extends Command
{
    protected $signature = 'saas:create-website
        {subdomain : The free subdomain label (e.g. demo-store)}
        {--name= : Human-friendly site name}
        {--template= : Microweber template name}
        {--db= : Database driver (mysql|sqlite)}
        {--install-type= : symlink|standalone}
        {--plan= : Virtualmin server plan/template name}';

    protected $description = 'Provision a new SaaS Microweber website on the Virtualmin host';

    public function handle(WebsiteProvisioner $provisioner): int
    {
        $this->info('Provisioning website…');

        $website = $provisioner->provision([
            'subdomain' => (string) $this->argument('subdomain'),
            'name' => $this->option('name'),
            'template' => $this->option('template'),
            'db_driver' => $this->option('db'),
            'install_type' => $this->option('install-type'),
            'plan' => $this->option('plan'),
        ]);

        $this->table(['field', 'value'], [
            ['id', $website->id],
            ['domain', $website->domain],
            ['status', $website->status],
            ['system_username', $website->system_username],
            ['remote_installation_id', $website->remote_installation_id],
            ['error', $website->error_message],
        ]);

        if ($website->status === \Modules\SaasPanel\Models\Website::STATUS_ERROR) {
            $this->error('Provisioning failed: ' . $website->error_message);

            return self::FAILURE;
        }

        if ($website->isActive()) {
            $this->info('Live: https://' . $website->domain);
            $this->line('Admin: ' . $provisioner->adminUrl($website));
        } else {
            $this->warn('Still building — run with sync later or check the panel. Domain: ' . $website->domain);
        }

        return self::SUCCESS;
    }
}
