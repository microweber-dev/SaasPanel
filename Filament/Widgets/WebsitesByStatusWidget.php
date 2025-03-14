<?php

namespace Modules\SaasPanel\Filament\Widgets;

use Filament\Widgets\TableWidget;
use Filament\Tables;
use Modules\SaasPanel\Models\Website;

class WebsitesByStatusWidget extends TableWidget
{
    protected static ?string $heading = 'Websites by Status';
    
    protected int | string | array $columnSpan = 'full';
    
    protected function getTableQuery()
    {
        return Website::query()
            ->selectRaw('status, COUNT(*) as count')
            ->groupBy('status');
    }
    
    protected function getTableColumns(): array
    {
        return [
            Tables\Columns\TextColumn::make('status')
                ->sortable()
                ->formatStateUsing(function ($state) {
                    $statusMap = [
                        Website::STATUS_ACTIVE => 'Active',
                        Website::STATUS_INACTIVE => 'Inactive',
                        Website::STATUS_BUILDING => 'Building',
                        Website::STATUS_SUSPENDED => 'Suspended',
                        Website::STATUS_TERMINATED => 'Terminated',
                        Website::STATUS_DELETED => 'Deleted',
                        Website::STATUS_PENDING => 'Pending',
                        Website::STATUS_ERROR => 'Error',
                    ];
                    
                    return $statusMap[$state] ?? ucfirst($state);
                }),
            Tables\Columns\TextColumn::make('count')
                ->sortable()
                ->label('Number of Websites')
                ->formatStateUsing(fn ($state) => number_format($state)),
            Tables\Columns\TextColumn::make('percentage')
                ->label('Percentage')
                ->getStateUsing(function ($record) {
                    $total = Website::count();
                    if ($total === 0) return '0%';
                    
                    return round(($record->count / $total) * 100) . '%';
                }),
        ];
    }
    
    protected function getTableActions(): array
    {
        return [
            Tables\Actions\Action::make('view')
                ->url(fn ($record) => route('filament.resources.websites.index', [
                    'tableFilters[status][value]' => $record->status
                ]))
                ->icon('heroicon-o-eye'),
        ];
    }
    
    protected function getTableEmptyStateIcon(): ?string
    {
        return 'heroicon-o-chart-pie';
    }
    
    protected function getTableEmptyStateHeading(): ?string
    {
        return 'No website data available';
    }
} 