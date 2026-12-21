<?php

namespace Modules\SaasPanel\Providers;

use Illuminate\Support\ServiceProvider;
use Modules\SaasPanel\Console\Commands\CreateWebsiteCommand;
use Modules\SaasPanel\Services\VirtualminApiClient;
use Modules\SaasPanel\Services\WebsiteProvisioner;

class SaasPanelServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/config.php', 'saaspanel');

        $this->app->singleton(VirtualminApiClient::class, fn () => new VirtualminApiClient());
        $this->app->singleton(WebsiteProvisioner::class, fn ($app) => new WebsiteProvisioner($app->make(VirtualminApiClient::class)));

        // Provision a website when a hosting order is paid.
        $this->app->register(SaasPanelEventServiceProvider::class);

        // Filament v5 admin sub-panel at {admin}/saas
        $this->app->register(SaasPanelPanelProvider::class);
    }

    public function boot(): void
    {
        $this->loadMigrationsFrom(__DIR__ . '/../database/migrations');

        if ($this->app->runningInConsole()) {
            $this->commands([
                CreateWebsiteCommand::class,
            ]);
        }
    }
}
