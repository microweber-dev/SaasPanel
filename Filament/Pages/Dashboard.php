<?php

namespace Modules\SaasPanel\Filament\Pages;

use Filament\Pages\Page;
use Modules\SaasPanel\Filament\Widgets\DashboardStatsOverview;
use Modules\SaasPanel\Filament\Widgets\RecentWebsitesWidget;
use Modules\SaasPanel\Filament\Widgets\RecentServerAccountsWidget;
use Modules\SaasPanel\Filament\Widgets\ServerStatusWidget;
use Modules\SaasPanel\Filament\Widgets\WebsitesByStatusWidget;

class Dashboard extends Page
{
    protected static string $view = 'modules.saaspanel::filament.pages.dashboard';

    protected static ?string $slug = 'saas-panel-dashboard';

    protected static ?string $navigationGroup = 'SaaS Panel';

    protected static ?int $navigationSort = 1;

    protected function getHeaderWidgets(): array
    {
        return [
//            DashboardStatsOverview::class,
//            ServerStatusWidget::class,
        ];
    }

    protected function getFooterWidgets(): array
    {
        return [
//            RecentWebsitesWidget::class,
//            RecentServerAccountsWidget::class,
//            WebsitesByStatusWidget::class,
        ];
    }
}
