<?php

namespace Modules\SaasPanel\Providers;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Support\ServiceProvider;
use Livewire\Livewire;
use MicroweberPackages\FilamentRegistry\Facades\FilamentRegistry;
use Modules\SaasPanel\Console\Commands\BuildTemplateThumbsCommand;
use Modules\SaasPanel\Console\Commands\CreateWebsiteCommand;
use Modules\SaasPanel\Console\Commands\FillPreparedAccountsCommand;
use Modules\SaasPanel\Console\Commands\FinalizeClaimCommand;
use Modules\SaasPanel\Console\Commands\SyncCustomDomainsCommand;
use Modules\SaasPanel\Console\Commands\SyncBuildingSitesCommand;
use Modules\SaasPanel\Livewire\BuildingSite;
use Modules\SaasPanel\Livewire\Projects;
use Modules\SaasPanel\Livewire\SignIn;
use Modules\SaasPanel\Livewire\SignUp;
use Modules\SaasPanel\Filament\Customer\Pages\BuildingWebsite;
use Modules\SaasPanel\Filament\Customer\Pages\CreateWebsite;
use Modules\SaasPanel\Filament\Customer\Pages\MyWebsites;
use Modules\SaasPanel\Services\PreparedPool;
use Modules\SaasPanel\Services\VirtualminApiClient;
use Modules\SaasPanel\Services\WebsiteProvisioner;

class SaasPanelServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/config.php', 'saaspanel');

        $this->app->singleton(VirtualminApiClient::class, fn () => new VirtualminApiClient());
        $this->app->singleton(WebsiteProvisioner::class, fn ($app) => new WebsiteProvisioner($app->make(VirtualminApiClient::class)));
        $this->app->singleton(PreparedPool::class, fn ($app) => new PreparedPool($app->make(WebsiteProvisioner::class)));

        // Provision a website when a hosting order is paid.
        $this->app->register(SaasPanelEventServiceProvider::class);

        // Filament v5 admin sub-panel at {admin}/saas
        $this->app->register(SaasPanelPanelProvider::class);

        // Customer-facing website creation + management pages, surfaced in the
        // `profile` panel (any authenticated user). Registered here (register
        // phase) so they are present before the profile panel's deferred
        // configuration closure reads FilamentRegistry::getPages('profile').
        FilamentRegistry::registerPage(MyWebsites::class, 'profile', 'profile');
        FilamentRegistry::registerPage(CreateWebsite::class, 'profile', 'profile');
        FilamentRegistry::registerPage(BuildingWebsite::class, 'profile', 'profile');
    }

    public function boot(): void
    {
        $this->loadMigrationsFrom(__DIR__ . '/../database/migrations');
        $this->loadViewsFrom(__DIR__ . '/../resources/views', 'saaspanel');
        $this->loadRoutesFrom(__DIR__ . '/../routes/web.php');

        // Custom-branded auth pages (full-page Livewire components) for the SaaS site.
        Livewire::component('saas-sign-in', SignIn::class);
        Livewire::component('saas-sign-up', SignUp::class);
        Livewire::component('saas-projects', Projects::class);
        Livewire::component('saas-building', BuildingSite::class);

        if ($this->app->runningInConsole()) {
            $this->commands([
                CreateWebsiteCommand::class,
                SyncCustomDomainsCommand::class,
                SyncBuildingSitesCommand::class,
                FillPreparedAccountsCommand::class,
                FinalizeClaimCommand::class,
                BuildTemplateThumbsCommand::class,
            ]);

            // Advance connected custom domains pending → active once the
            // customer's DNS + the alias vhost confirm the domain is live.
            $this->app->booted(function () {
                $schedule = $this->app->make(Schedule::class);
                $schedule->command('saas:sync-custom-domains')
                    ->everyTenMinutes()
                    ->withoutOverlapping()
                    ->runInBackground();

                // Keep the prepared-accounts pool topped up (each tick builds at
                // most fill_batch sites and no-ops when the pool is full).
                if (config('saaspanel.prepared.enabled', true)) {
                    $schedule->command('saas:prepared-accounts:fill')
                        ->everyThirtyMinutes()
                        ->withoutOverlapping()
                        ->runInBackground();
                }
            });
        }
    }
}
