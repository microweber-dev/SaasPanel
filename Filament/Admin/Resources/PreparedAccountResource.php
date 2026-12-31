<?php

namespace Modules\SaasPanel\Filament\Admin\Resources;

use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Forms;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Schema as DbSchema;
use Modules\SaasPanel\Filament\Admin\Resources\PreparedAccountResource\Pages;
use Modules\SaasPanel\Models\Website;
use Modules\SaasPanel\Services\PreparedPool;

/**
 * Admin view of the prepared-accounts pool: ready, unclaimed sites that are
 * handed out instantly on customer create. Mirrors the old "Prepared Accounts"
 * tab — list the pool, generate more, delete.
 */
class PreparedAccountResource extends Resource
{
    protected static ?string $model = Website::class;

    protected static ?string $recordTitleAttribute = 'domain';

    protected static string | \UnitEnum | null $navigationGroup = 'SaaS';

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-queue-list';

    protected static ?string $navigationLabel = 'Prepared Accounts';

    protected static ?string $modelLabel = 'Prepared account';

    protected static ?string $pluralModelLabel = 'Prepared accounts';

    protected static ?int $navigationSort = 15;

    public static function shouldRegisterNavigation(): bool
    {
        return DbSchema::hasTable('websites')
            && DbSchema::hasColumn('websites', 'is_prepared')
            && (bool) config('saaspanel.prepared.enabled', true);
    }

    public static function canViewAny(): bool
    {
        return static::shouldRegisterNavigation();
    }

    public static function getNavigationBadge(): ?string
    {
        if (! DbSchema::hasColumn('websites', 'is_prepared')) {
            return null;
        }
        $available = Website::query()->preparedAvailable()->count();

        return (string) $available;
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->where('is_prepared', true);
    }

    public static function form(Schema $schema): Schema
    {
        // Pool sites aren't hand-edited.
        return $schema->schema([]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')->sortable(),
                Tables\Columns\TextColumn::make('domain')
                    ->searchable()
                    ->sortable()
                    ->url(fn (Website $r): ?string => $r->domain ? ('https://' . $r->domain) : null, true),
                Tables\Columns\TextColumn::make('template_name')->label('Template')->sortable()->searchable(),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'active' => 'success',
                        'building', 'pending' => 'warning',
                        'error' => 'danger',
                        default => 'gray',
                    })
                    ->sortable(),
                Tables\Columns\TextColumn::make('system_username')->label('Unix user')->toggleable(),
                Tables\Columns\TextColumn::make('created_at')->dateTime()->sortable(),
            ])
            ->recordActions([
                Action::make('open')
                    ->label('Preview')
                    ->icon('heroicon-o-arrow-top-right-on-square')
                    ->url(fn (Website $r): ?string => $r->domain ? ('https://' . $r->domain) : null, true)
                    ->visible(fn (Website $r): bool => $r->isActive()),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([DeleteBulkAction::make()]),
            ])
            ->headerActions([
                Action::make('fill')
                    ->label('Fill pool now')
                    ->icon('heroicon-o-plus-circle')
                    ->color('primary')
                    ->schema([
                        Forms\Components\Select::make('template')
                            ->label('Template')
                            ->options(fn () => array_combine(
                                app(PreparedPool::class)->trackedTemplates(),
                                app(PreparedPool::class)->trackedTemplates()
                            ))
                            ->helperText('Leave empty to top up every tracked template.')
                            ->native(false),
                        Forms\Components\TextInput::make('batch')
                            ->label('How many to build now')
                            ->numeric()
                            ->minValue(1)
                            ->maxValue(20)
                            ->default((int) config('saaspanel.prepared.fill_batch', 5)),
                    ])
                    ->action(function (array $data) {
                        $pool = app(PreparedPool::class);
                        $summary = $pool->fill($data['template'] ?: null, (int) ($data['batch'] ?? 0) ?: null);

                        $built = array_sum(array_column($summary, 'built'));
                        $errors = array_sum(array_column($summary, 'errors'));

                        Notification::make()
                            ->title($built . ' prepared site(s) built')
                            ->body($errors ? ($errors . ' build(s) failed — check the host/API.') : 'Pool topped up.')
                            ->{$errors ? 'warning' : 'success'}()
                            ->send();
                    }),
            ])
            ->defaultSort('id', 'asc')
            ->emptyStateHeading('No prepared accounts yet')
            ->emptyStateDescription('Use “Fill pool now” to pre-build ready sites, or they will be created on the schedule.');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPreparedAccounts::route('/'),
        ];
    }
}
