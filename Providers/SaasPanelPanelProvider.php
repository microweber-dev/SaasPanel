<?php

namespace Modules\SaasPanel\Providers;

use Filament\Navigation\NavigationItem;
use Filament\Panel;
use Filament\View\PanelsRenderHook;
use Illuminate\Support\Facades\Blade;
use MicroweberPackages\Admin\Filament\FilamentAdminPanelProvider;
use MicroweberPackages\MicroweberFilamentTheme\MicroweberFilamentTheme;

class SaasPanelPanelProvider extends FilamentAdminPanelProvider
{
    public string $filamentId = 'admin-saas';

    public function panel(Panel $panel): Panel
    {
        $panel = $this->getBasePanel($panel);

        $panel
            ->path(mw_admin_prefix_url() . '/saas')
            ->default(false)
            ->login(false)
            ->discoverResources(
                in: __DIR__ . '/../Filament/Admin/Resources',
                for: 'Modules\\SaasPanel\\Filament\\Admin\\Resources'
            )
            ->navigationItems([
                NavigationItem::make('SaaS Websites')
                    ->url(admin_url('saas'))
                    ->icon('heroicon-o-globe-alt')
                    ->group('SaaS')
                    ->sort(10),
                NavigationItem::make('Back to admin')
                    ->url(admin_url())
                    ->group('System Settings')
                    ->sort(20000)
                    ->icon('heroicon-o-arrow-right-end-on-rectangle'),
            ])
            ->middleware($this->getPanelMiddlewares())
            ->authGuard('web')
            ->authMiddleware([
                \MicroweberPackages\Filament\Http\Middleware\AuthenticateAdmin::class,
            ]);

        $panel->renderHook(
            name: PanelsRenderHook::TOPBAR_START,
            hook: fn (): string => Blade::render('@livewire(\'admin-top-navigation-actions\')')
        );

        $panel->plugin(new MicroweberFilamentTheme());

        return $panel;
    }
}
