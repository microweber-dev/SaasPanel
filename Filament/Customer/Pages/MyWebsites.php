<?php

namespace Modules\SaasPanel\Filament\Customer\Pages;

use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Modules\SaasPanel\Models\Website;
use Modules\SaasPanel\Services\WebsiteProvisioner;

/**
 * Customer "use part": the dashboard where a signed-in user sees the websites
 * they have created, opens them, logs into their admin (token SSO), and checks
 * provisioning status. Lives in the `profile` panel (any authenticated user).
 *
 * The companion CreateWebsite page drives the creation flow.
 */
class MyWebsites extends Page implements HasTable
{
    use InteractsWithTable;

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-globe-alt';
    protected string $view = 'saaspanel::filament.customer.pages.my-websites';
    protected static ?int $navigationSort = 20;

    public function getTitle(): string
    {
        return __('My Websites');
    }

    public static function getNavigationLabel(): string
    {
        return __('My Websites');
    }

    public static function getNavigationGroup(): ?string
    {
        return __('Websites');
    }

    public static function shouldRegisterNavigation(): bool
    {
        return self::saasEnabled();
    }

    public static function canAccess(): bool
    {
        return self::saasEnabled();
    }

    /**
     * SaaS customer pages only exist on a hub install — one where the
     * `websites` table has been migrated. On plain content/demo sites that
     * share the codebase the table is absent, so the pages stay hidden and
     * inaccessible rather than 500-ing on a missing table.
     */
    protected static function saasEnabled(): bool
    {
        return auth()->check() && Schema::hasTable('websites');
    }

    public function table(Table $table): Table
    {
        return $table
            // Page already renders the "My Websites" heading; keep only the
            // descriptive subline here to avoid a duplicated title.
            ->description(__('Websites you have created on the platform.'))
            ->query(
                Website::query()->where('user_id', (int) Auth::id())
            )
            ->columns([
                TextColumn::make('name')
                    ->label(__('Name'))
                    ->weight('bold')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('domain')
                    ->label(__('Address'))
                    ->url(fn (Website $r) => $r->public_url)
                    ->openUrlInNewTab()
                    ->color('primary')
                    ->copyable(),
                TextColumn::make('status')
                    ->label(__('Status'))
                    ->badge()
                    ->formatStateUsing(fn (string $state) => ucfirst($state))
                    ->color(fn (string $state) => match ($state) {
                        Website::STATUS_ACTIVE => 'success',
                        Website::STATUS_BUILDING, Website::STATUS_PENDING => 'warning',
                        Website::STATUS_ERROR => 'danger',
                        Website::STATUS_SUSPENDED => 'gray',
                        default => 'gray',
                    }),
                TextColumn::make('created_at')
                    ->label(__('Created'))
                    ->since()
                    ->sortable(),
            ])
            ->headerActions([
                Action::make('create')
                    ->label(__('Create a website'))
                    ->icon('heroicon-o-plus')
                    ->color('primary')
                    ->url(CreateWebsite::getUrl()),
            ])
            ->actions([
                Action::make('open')
                    ->label(__('Open site'))
                    ->icon('heroicon-o-arrow-top-right-on-square')
                    ->color('gray')
                    ->url(fn (Website $r) => $r->public_url, shouldOpenInNewTab: true)
                    ->visible(fn (Website $r) => $r->isActive()),
                Action::make('login')
                    ->label(__('Log in to admin'))
                    ->icon('heroicon-o-key')
                    ->color('primary')
                    ->url(fn (Website $r) => app(WebsiteProvisioner::class)->siteLoginUrl($r), shouldOpenInNewTab: true)
                    ->visible(fn (Website $r) => $r->isActive()),
                Action::make('refresh')
                    ->label(__('Refresh status'))
                    ->icon('heroicon-o-arrow-path')
                    ->color('gray')
                    ->action(function (Website $r) {
                        app(WebsiteProvisioner::class)->refreshStatus($r);
                        Notification::make()
                            ->title(__('Status refreshed'))
                            ->body(ucfirst($r->fresh()->status))
                            ->success()
                            ->send();
                    })
                    ->visible(fn (Website $r) => in_array($r->status, [Website::STATUS_BUILDING, Website::STATUS_PENDING, Website::STATUS_ERROR], true)),
            ])
            ->defaultSort('created_at', 'desc')
            ->emptyStateHeading(__('No websites yet'))
            ->emptyStateDescription(__('Create your first website to get started.'))
            ->emptyStateIcon('heroicon-o-globe-alt')
            ->emptyStateActions([
                Action::make('create_empty')
                    ->label(__('Create a website'))
                    ->icon('heroicon-o-plus')
                    ->color('primary')
                    ->url(CreateWebsite::getUrl()),
            ]);
    }
}
