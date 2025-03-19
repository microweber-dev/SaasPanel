<?php

namespace Modules\SaasPanel\Providers;

use Filament\Facades\Filament;
use Filament\Navigation\NavigationItem;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Route;
use MicroweberPackages\LaravelModules\Providers\BaseModuleServiceProvider;
use MicroweberPackages\Filament\Facades\FilamentRegistry;
use MicroweberPackages\Microweber\Facades\Microweber;
use Modules\SaasPanel\Filament\Pages\Dashboard;
use Modules\SaasPanel\Filament\Pages\Settings;
use Modules\SaasPanel\Filament\Resources\WebsiteResource;
use Modules\SaasPanel\Filament\Resources\WebsiteServerAccountPreparedResource;
use Modules\SaasPanel\Filament\Resources\WebsiteServerAccountResource;
use Modules\SaasPanel\Filament\Resources\WebsiteServerResource;
use Modules\SaasPanel\Filament\Resources\WebsiteTemplateResource;
use Modules\SaasPanel\Models\WebsiteServerAccountPrepared;


class SaasPanelServiceProvider extends BaseModuleServiceProvider
{
    protected string $moduleName = 'SaasPanel';

    protected string $moduleNameLower = 'saaspanel';

    /**
     * Boot the application events.
     */
    public function boot(): void
    {
        Filament::serving(function () {
//            Filament::registerNavigationGroups([
//                NavigationGroup::make()
//                    ->label('SaaS')
//            ]);
            Filament::registerNavigationItems([
                NavigationItem::make('Panel')
                    ->url('/admin/saas-panel', shouldOpenInNewTab: true)
                    ->icon('heroicon-o-cog')
//                    ->group('SaaS')
//                    ->sort(3),
            ]);
        });

    }

    /**
     * Register the service provider.
     */
    public function register(): void
    {
        $this->registerTranslations();
        $this->registerConfig();
        $this->registerViews();
        $this->loadMigrationsFrom(module_path($this->moduleName, 'database/migrations'));
       // $this->loadRoutesFrom(module_path($this->moduleName, 'routes/web.php'));

        $this->app->register(SaasPanelFilamentAdminPanelProvider::class);

        // Register filament page for Microweber module settings
//         FilamentRegistry::registerPage(Settings::class);
//         FilamentRegistry::registerPage(Dashboard::class);
//         FilamentRegistry::registerResource(WebsiteServerResource::class);
//         FilamentRegistry::registerResource(WebsiteTemplateResource::class);
//         FilamentRegistry::registerResource(WebsiteResource::class);
//         FilamentRegistry::registerResource(WebsiteServerAccountResource::class);
//         FilamentRegistry::registerResource(WebsiteServerAccountPreparedResource::class);

    }

}
