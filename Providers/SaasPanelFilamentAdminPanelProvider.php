<?php

namespace Modules\SaasPanel\Providers;

use Filament\Panel;
use Filament\Support\Colors\Color;
use MicroweberPackages\MicroweberFilamentTheme\MicroweberFilamentTheme;
use MicroweberPackages\Admin\Filament\FilamentAdminPanelProvider;
use Modules\SaasBilling\Filament\Pages\Settings;
use Modules\SaasBilling\Filament\Resources\BillingUserResource;
use Modules\SaasBilling\Filament\Resources\SubscriptionPlanGroupsResource;
use Modules\SaasBilling\Filament\Resources\SubscriptionPlanResource;
use Modules\SaasPanel\Filament\Resources\WebsiteServerAccountPreparedResource;
use Modules\SaasPanel\Filament\Resources\WebsiteServerAccountResource;

class SaasPanelFilamentAdminPanelProvider extends FilamentAdminPanelProvider
{
    public string $filamentId = 'admin-saas-panel';
    public string $filamentPath = 'admin/saas-panel';

    public function panel(Panel $panel): Panel
    {
        $panel
            ->id('admin-saas-panel')
            ->path('admin/saas-panel')
            ->globalSearch(true)
            ->globalSearchKeyBindings(['command+k', 'ctrl+k'])
            ->font('Inter')
            ->brandLogoHeight('34px')
            ->brandLogo(fn () => mw()->ui->admin_logo())
            ->brandName(fn () => mw()->ui->brand_name() . ' Panel')
            ->unsavedChangesAlerts()
            ->sidebarWidth('15rem')
            ->databaseNotifications(true)
            ->colors([
                'primary' => Color::Blue,
            ])
            ->discoverPages(
                in: __DIR__ . '/../Filament/Pages',
                for: 'Modules\\SaasPanel\\Filament\\Pages'
            )
            ->discoverResources(
                in: __DIR__ . '/../Filament/Resources',
                for: 'Modules\\SaasPanel\\Filament\\Resources'
            )
            ->discoverWidgets(
                in: __DIR__ . '/../Filament/Widgets',
                for: 'Modules\\SaasPanel\\Filament\\Widgets'
            )
            ->middleware($this->getPanelMiddlewares())
            ->authGuard('web')
            ->authMiddleware([

                //  Authenticate::class,
                \MicroweberPackages\Filament\Http\Middleware\AuthenticateAdmin::class,
                //  Admin::class,

            ]);

        $panel->plugin(new MicroweberFilamentTheme());

      //  MicroweberFilamentTheme::configure();

        return $panel;
    }
}
