<?php

namespace Modules\SaasPanel\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Card;
use Modules\SaasPanel\Models\WebsiteServer;
use Modules\SaasPanel\Models\WebsiteServerAccount;

class ServerStatusWidget extends StatsOverviewWidget
{
    protected function getCards(): array
    {
        $servers = WebsiteServer::all();
        $cards = [];
        
        // Count active and inactive servers
        $activeServers = 0;
        $inactiveServers = 0;
        
        foreach ($servers as $server) {
            // In a real implementation, you would check the actual server status
            // This is a placeholder that assumes all servers are online
            $isOnline = true;
            
            if ($isOnline) {
                $activeServers++;
            } else {
                $inactiveServers++;
            }
            
            // Get the number of accounts on this server
            $accountsCount = WebsiteServerAccount::where('website_server_id', $server->id)->count();
            
            $cards[] = Card::make($server->name, $isOnline ? 'Online' : 'Offline')
                ->description($accountsCount . ' accounts' . ($server->type ? ' • ' . $server->type : ''))
                ->descriptionIcon('heroicon-o-server')
                ->color($isOnline ? 'success' : 'danger');
        }
        
        // Add summary cards if we have servers
        if (count($servers) > 0) {
            // Add these at the beginning of the array
            array_unshift(
                $cards,
                Card::make('Server Health', round(($activeServers / count($servers)) * 100) . '%')
                    ->description($activeServers . ' of ' . count($servers) . ' servers online')
                    ->descriptionIcon('heroicon-o-check-circle')
                    ->color('success')
            );
        }
        
        // If no servers, show a placeholder
        if (empty($cards)) {
            $cards[] = Card::make('No Servers', 'No servers configured')
                ->description('Add servers in settings')
                ->descriptionIcon('heroicon-o-exclamation-circle')
                ->color('gray');
        }
        
        return $cards;
    }
} 