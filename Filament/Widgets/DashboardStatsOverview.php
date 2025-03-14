<?php

namespace Modules\SaasPanel\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Card;
use Modules\SaasPanel\Models\Website;
use Modules\SaasPanel\Models\WebsiteTemplate;
use Modules\SaasPanel\Models\WebsiteServer;
use Modules\SaasPanel\Models\WebsiteServerPlan;
use Modules\SaasPanel\Models\WebsiteServerAccount;
use Illuminate\Support\Carbon;

class DashboardStatsOverview extends StatsOverviewWidget
{
    protected function getCards(): array
    {
        // Get counts with additional insights
        $totalWebsites = Website::count();
        $activeWebsites = Website::where('status', Website::STATUS_ACTIVE)->count();
        $inactiveWebsites = Website::where('status', '!=', Website::STATUS_ACTIVE)->count();
        $websitesCreatedToday = Website::whereDate('created_at', Carbon::today())->count();
        $websitesCreatedThisWeek = Website::where('created_at', '>=', Carbon::now()->subDays(7))->count();
        $websitesCreatedThisMonth = Website::where('created_at', '>=', Carbon::now()->startOfMonth())->count();
        
        $totalTemplates = WebsiteTemplate::count();
        $totalServers = WebsiteServer::count();
        $totalServerPlans = WebsiteServerPlan::count();
        $totalServerAccounts = WebsiteServerAccount::count();
        $newServerAccountsThisWeek = WebsiteServerAccount::where('created_at', '>=', Carbon::now()->subDays(7))->count();
        
        // Calculate growth percentages
        $lastMonthWebsites = Website::where('created_at', '>=', Carbon::now()->subMonths(1)->startOfMonth())
            ->where('created_at', '<', Carbon::now()->startOfMonth())
            ->count();
        $growthRate = $lastMonthWebsites > 0 
            ? round(($websitesCreatedThisMonth / $lastMonthWebsites - 1) * 100) 
            : 100;
        
        return [
            Card::make('Total Websites', $totalWebsites)
                ->description($websitesCreatedThisMonth . ' created this month (' . ($growthRate >= 0 ? '+' : '') . $growthRate . '%)')
                ->descriptionIcon($growthRate >= 0 ? 'heroicon-o-trending-up' : 'heroicon-o-trending-down')
                ->chart([
                    $websitesCreatedThisMonth - 6 > 0 ? $websitesCreatedThisMonth - 6 : 1, 
                    $websitesCreatedThisMonth - 5 > 0 ? $websitesCreatedThisMonth - 5 : 2, 
                    $websitesCreatedThisMonth - 3 > 0 ? $websitesCreatedThisMonth - 3 : 3, 
                    $websitesCreatedThisMonth - 2 > 0 ? $websitesCreatedThisMonth - 2 : 4, 
                    $websitesCreatedThisMonth - 1 > 0 ? $websitesCreatedThisMonth - 1 : 5, 
                    $websitesCreatedThisMonth
                ])
                ->color($growthRate >= 0 ? 'success' : 'danger'),
                
            Card::make('Active Websites', $activeWebsites)
                ->description(round(($activeWebsites / max(1, $totalWebsites)) * 100) . '% of total')
                ->descriptionIcon('heroicon-o-check-circle')
                ->color('success'),
                
            Card::make('Inactive Websites', $inactiveWebsites)
                ->description(round(($inactiveWebsites / max(1, $totalWebsites)) * 100) . '% of total')
                ->descriptionIcon('heroicon-o-x-circle')
                ->color('danger'),
                
            Card::make('New Websites (7 days)', $websitesCreatedThisWeek)
                ->description('Daily avg: ' . round($websitesCreatedThisWeek / 7, 1))
                ->descriptionIcon('heroicon-o-calendar')
                ->chart([
                    Website::whereDate('created_at', Carbon::now()->subDays(6))->count(),
                    Website::whereDate('created_at', Carbon::now()->subDays(5))->count(),
                    Website::whereDate('created_at', Carbon::now()->subDays(4))->count(),
                    Website::whereDate('created_at', Carbon::now()->subDays(3))->count(),
                    Website::whereDate('created_at', Carbon::now()->subDays(2))->count(),
                    Website::whereDate('created_at', Carbon::now()->subDays(1))->count(),
                    Website::whereDate('created_at', Carbon::now())->count(),
                ])
                ->color('primary'),
                
            Card::make('Templates', $totalTemplates)
                ->description('Available templates')
                ->descriptionIcon('heroicon-o-template')
                ->color('primary'),
                
            Card::make('Servers', $totalServers)
                ->description('Website servers')
                ->descriptionIcon('heroicon-o-server')
                ->color('warning'),
                
            Card::make('Server Plans', $totalServerPlans)
                ->description('Available server plans')
                ->descriptionIcon('heroicon-o-currency-dollar')
                ->color('info'),
                
            Card::make('Server Accounts', $totalServerAccounts)
                ->description($newServerAccountsThisWeek . ' new this week')
                ->descriptionIcon('heroicon-o-user-group')
                ->color('danger'),
        ];
    }
} 