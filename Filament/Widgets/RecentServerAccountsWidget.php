<?php

namespace Modules\SaasPanel\Filament\Widgets;

use Filament\Widgets\TableWidget;
use Filament\Tables;
use Modules\SaasPanel\Models\WebsiteServerAccount;

class RecentServerAccountsWidget extends TableWidget
{
    protected static ?string $heading = 'Recently Created Server Accounts';
    
    protected int | string | array $columnSpan = 'full';
    
    protected int $limit = 10;
    
    protected function getTableQuery()
    {
        return WebsiteServerAccount::query()->latest()->limit($this->limit);
    }
    
    protected function getTableColumns(): array
    {
        return [
            Tables\Columns\TextColumn::make('domain')
                ->searchable()
                ->sortable()
                ->url(fn (WebsiteServerAccount $record): string => "https://{$record->domain}")
                ->openUrlInNewTab(),
            Tables\Columns\TextColumn::make('user.username')
                ->label('User')
                ->searchable(),
            Tables\Columns\TextColumn::make('server.name')
                ->label('Server')
                ->searchable(),
            Tables\Columns\TextColumn::make('website.name')
                ->label('Website')
                ->searchable(),
            Tables\Columns\TextColumn::make('template.name')
                ->label('Template'),
            Tables\Columns\BadgeColumn::make('status')
                ->colors([
                    'success' => 'active',
                    'danger' => 'inactive',
                ]),
            Tables\Columns\TextColumn::make('created_at')
                ->dateTime()
                ->sortable(),
        ];
    }
    
    protected function getTableActions(): array
    {
        return [
            Tables\Actions\Action::make('view')
                ->url(fn (WebsiteServerAccount $record): string => "https://{$record->domain}")
                ->icon('heroicon-o-eye')
                ->openUrlInNewTab(),
            Tables\Actions\Action::make('edit')
                ->url(fn (WebsiteServerAccount $record): string => route('filament.resources.website-server-accounts.edit', ['record' => $record]))
                ->icon('heroicon-o-pencil'),
        ];
    }
    
    protected function getTableEmptyStateIcon(): ?string
    {
        return 'heroicon-o-server';
    }
    
    protected function getTableEmptyStateHeading(): ?string
    {
        return 'No server accounts found';
    }
    
    protected function getTableEmptyStateDescription(): ?string
    {
        return 'Server accounts will appear here once created.';
    }
} 