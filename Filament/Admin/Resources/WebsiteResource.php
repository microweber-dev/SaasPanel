<?php

namespace Modules\SaasPanel\Filament\Admin\Resources;

use Filament\Forms;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Notifications\Notification;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\BulkActionGroup;
use Modules\SaasPanel\Filament\Admin\Resources\WebsiteResource\Pages;
use Modules\SaasPanel\Models\Website;
use Modules\SaasPanel\Services\WebsiteProvisioner;

class WebsiteResource extends Resource
{
    protected static ?string $model = Website::class;

    protected static ?string $recordTitleAttribute = 'domain';

    protected static string | \UnitEnum | null $navigationGroup = 'SaaS';

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-globe-alt';

    protected static ?string $navigationLabel = 'SaaS Websites';

    protected static ?string $modelLabel = 'Website';

    /**
     * SaaS admin surfaces only exist on a hub install (where `websites` is
     * migrated). The module ships to every site via the shared tree, so on a
     * plain content/demo site the resource stays hidden and inaccessible
     * rather than 500-ing on a missing table.
     */
    public static function shouldRegisterNavigation(): bool
    {
        return \Illuminate\Support\Facades\Schema::hasTable('websites');
    }

    public static function canViewAny(): bool
    {
        return \Illuminate\Support\Facades\Schema::hasTable('websites');
    }

    public static function form(Schema $schema): Schema
    {
        $baseDomain = (string) config('saaspanel.base_domain');

        return $schema->schema([
            Section::make('New website')
                ->description('Provision a new Microweber site on the Virtualmin host.')
                ->schema([
                    Forms\Components\TextInput::make('free_domain_name')
                        ->label('Subdomain')
                        ->required()
                        ->suffix('.' . $baseDomain)
                        ->helperText('Lowercase letters, numbers and dashes. The full domain is <subdomain>.' . $baseDomain)
                        ->disabledOn('edit'),
                    Forms\Components\TextInput::make('name')
                        ->label('Site name')
                        ->maxLength(190),
                    Forms\Components\Select::make('template_name')
                        ->label('Template')
                        ->options(static::templateOptions())
                        ->default(config('saaspanel.defaults.template', 'Bootstrap'))
                        ->searchable(),
                    Forms\Components\Select::make('db_driver')
                        ->label('Database')
                        ->options(['sqlite' => 'SQLite', 'mysql' => 'MySQL'])
                        ->default(config('saaspanel.defaults.db_driver', 'sqlite')),
                    Forms\Components\Select::make('install_type')
                        ->label('Install type')
                        ->options(['symlink' => 'Symlink (shared core)', 'standalone' => 'Standalone'])
                        ->default(config('saaspanel.defaults.install_type', 'symlink')),
                ])->columns(2),

            Section::make('Status')
                ->schema([
                    Forms\Components\TextInput::make('domain')->disabled(),
                    Forms\Components\TextInput::make('status')->disabled(),
                    Forms\Components\TextInput::make('system_username')->disabled(),
                    Forms\Components\TextInput::make('error_message')->disabled(),
                ])->columns(2)
                ->hiddenOn('create'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('domain')
                    ->searchable()
                    ->sortable()
                    ->url(fn (Website $r): ?string => $r->domain ? ('https://' . $r->domain) : null, true),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'active' => 'success',
                        'building', 'pending' => 'warning',
                        'error' => 'danger',
                        'suspended' => 'gray',
                        default => 'gray',
                    })
                    ->sortable(),
                Tables\Columns\TextColumn::make('template_name')->label('Template')->toggleable(),
                Tables\Columns\TextColumn::make('system_username')->label('Unix user')->toggleable(),
                Tables\Columns\TextColumn::make('user.username')->label('Owner')->toggleable()->searchable(),
                Tables\Columns\TextColumn::make('created_at')->dateTime()->sortable()->toggleable(),
            ])
            ->recordActions([
                Action::make('open')
                    ->label('Open')
                    ->icon('heroicon-o-arrow-top-right-on-square')
                    ->url(fn (Website $r): ?string => $r->domain ? ('https://' . $r->domain) : null, true)
                    ->visible(fn (Website $r): bool => $r->isActive()),
                Action::make('admin')
                    ->label('Admin login')
                    ->icon('heroicon-o-key')
                    ->visible(fn (Website $r): bool => $r->isActive())
                    ->action(function (Website $r) {
                        $url = app(WebsiteProvisioner::class)->siteLoginUrl($r);
                        if ($url) {
                            return redirect()->away($url);
                        }
                        Notification::make()->title('Could not open admin')->danger()->send();
                    }),
                Action::make('sync')
                    ->label('Sync status')
                    ->icon('heroicon-o-arrow-path')
                    ->action(function (Website $r) {
                        app(WebsiteProvisioner::class)->refreshStatus($r);
                        Notification::make()->title('Status: ' . $r->fresh()->status)->success()->send();
                    }),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([DeleteBulkAction::make()]),
            ])
            ->defaultSort('created_at', 'desc');
    }

    /**
     * The main list is customer websites only — unclaimed prepared pool sites
     * live under their own "Prepared Accounts" resource.
     */
    public static function getEloquentQuery(): \Illuminate\Database\Eloquent\Builder
    {
        $query = parent::getEloquentQuery();

        if (\Illuminate\Support\Facades\Schema::hasColumn('websites', 'is_prepared')) {
            $query->where('is_prepared', false);
        }

        return $query;
    }

    public static function templateOptions(): array
    {
        $templates = ['Base', 'Bootstrap', 'Big', 'Beauty', 'Dream', 'Fitpower', 'Burger', 'Flower'];

        return array_combine($templates, $templates);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListWebsites::route('/'),
            'create' => Pages\CreateWebsite::route('/create'),
            'edit' => Pages\EditWebsite::route('/{record}/edit'),
        ];
    }
}
