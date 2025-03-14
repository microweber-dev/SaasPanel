<?php

namespace Modules\SaasPanel\Filament\Widgets;

use Filament\Widgets\TableWidget;
use Filament\Tables;
use Modules\SaasPanel\Models\Website;

class RecentWebsitesWidget extends TableWidget
{
    protected static ?string $heading = 'Recently Created Websites';
    
    protected int | string | array $columnSpan = 'full';
    
    // Increase the limit to show more websites
    protected int $limit = 10;
    
    protected function getTableQuery()
    {
        return Website::query()->latest()->limit($this->limit);
    }
    
    protected function getTableColumns(): array
    {
        return [
            Tables\Columns\TextColumn::make('name')
                ->searchable()
                ->sortable()
                ->limit(30),
            Tables\Columns\TextColumn::make('domain')
                ->searchable()
                ->sortable()
                ->url(fn (Website $record): string => "https://{$record->domain}")
                ->openUrlInNewTab(),
            Tables\Columns\TextColumn::make('user.username')
                ->label('User')
                ->searchable(),
            Tables\Columns\TextColumn::make('template.name')
                ->label('Template'),
            Tables\Columns\BadgeColumn::make('status')
                ->colors([
                    'success' => Website::STATUS_ACTIVE,
                    'danger' => [Website::STATUS_INACTIVE, Website::STATUS_SUSPENDED, Website::STATUS_TERMINATED, Website::STATUS_DELETED, Website::STATUS_ERROR],
                    'warning' => [Website::STATUS_BUILDING, Website::STATUS_PENDING],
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
                ->url(fn (Website $record): string => "https://{$record->domain}")
                ->icon('heroicon-o-eye')
                ->openUrlInNewTab(),
            Tables\Actions\Action::make('edit')
                ->url(fn (Website $record): string => route('filament.resources.websites.edit', ['record' => $record]))
                ->icon('heroicon-o-pencil'),
        ];
    }
    
    protected function getTableEmptyStateIcon(): ?string
    {
        return 'heroicon-o-globe';
    }
    
    protected function getTableEmptyStateHeading(): ?string
    {
        return 'No websites found';
    }
    
    protected function getTableEmptyStateDescription(): ?string
    {
        return 'Create your first website to get started.';
    }
    
    protected function getTableEmptyStateActions(): array
    {
        return [
            Tables\Actions\Action::make('create')
                ->label('Create Website')
                ->url(route('filament.resources.websites.create'))
                ->icon('heroicon-o-plus')
                ->button(),
        ];
    }
} 