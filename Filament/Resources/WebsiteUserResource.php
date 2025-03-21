<?php

namespace Modules\SaasPanel\Filament\Resources;

use Filament\Actions\Exports\Exporter;
use Filament\Actions\Exports\Models\Export;
use Modules\SaasPanel\Filament\Exports\WebsiteExport;
use Modules\SaasPanel\Filament\Resources\WebsiteUserResource\Pages;
use Modules\SaasPanel\Filament\Resources\WebsiteUserResource\RelationManagers;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Modules\SaasPanel\Models\WebsiteUser;
use Illuminate\Support\Facades\Password;
use Filament\Tables\Actions\Action;
use Filament\Tables\Actions\BulkAction;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\DB;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Carbon\Carbon;
use Modules\SaasPanel\Models\Order;
use Modules\SaasPanel\Models\Website;
use Illuminate\Database\Eloquent\Collection;

class WebsiteUserResource extends Resource
{
    protected static ?string $model = WebsiteUser::class;

    protected static ?string $navigationIcon = 'heroicon-o-user';

    protected static ?int $navigationSort = 2;

    protected static function sendPasswordResetLink(WebsiteUser $user): void
    {
        $status = Password::sendResetLink(
            ['email' => $user->email],
            function ($user, $token) {
                (DB::table('password_resets')
                    ->updateOrInsert(
                        ['email' => $user->email],
                        [
                            'token' => md5($token)
                        ]
                    ))
                    ? $user->sendPasswordResetNotification(md5($token))
                    : null;
            }
        );

        if ($status == Password::RESET_LINK_SENT) {
            Notification::make()
                ->title('Success')
                ->body('Password reset link sent to your email.')
                ->success()
                ->send();
        } else if ($status == Password::RESET_THROTTLED) {
            Notification::make()
                ->title('Error')
                ->body('Too many attempts. Please try again later.')
                ->danger()
                ->send();
        } else {
            Notification::make()
                ->title('Error')
                ->body('Something went wrong.')
                ->danger()
                ->send();
        }
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                //
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('# UserID')
                    ->sortable(),
                Tables\Columns\TextColumn::make('email')
                    ->label('Email')
                    ->sortable(),
                Tables\Columns\TextColumn::make('websites.domain')
                    ->badge()
                    ->searchable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Created At')
                    ->dateTime()
                    ->sortable(),
            ])
            ->defaultSort('id', 'desc')
            ->filters([
                Filter::make('createdAt')
                    ->form([
                        Forms\Components\DatePicker::make('created_at')
                            ->label('Created At')
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        if (isset($data['created_at'])) {
                            $query->whereDate('created_at', $data['created_at']);
                        }
                        return $query;
                    }),

                Filter::make('keyword')
                    ->form([
                        Forms\Components\TextInput::make('keyword')
                            ->label('Search')
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        if (isset($data['keyword'])) {
                            $query->where('email', 'like', '%' . $data['keyword'] . '%');
                        }
                        return $query;
                    }),

                Filter::make('dateBetween')
                    ->form([
                        Forms\Components\DatePicker::make('from')
                            ->label('From Date'),
                        Forms\Components\DatePicker::make('until')
                            ->label('Until Date'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        if (isset($data['from'])) {
                            $query->whereDate('created_at', '>=', $data['from']);
                        }
                        if (isset($data['until'])) {
                            $query->whereDate('created_at', '<=', $data['until']);
                        }
                        return $query;
                    }),

                TernaryFilter::make('isPublished')
                    ->label('Published Websites')
                    ->placeholder('All')
                    ->trueLabel('With Published Websites')
                    ->falseLabel('Without Published Websites')
                    ->queries(
                        true: fn (Builder $query) => $query->whereHas('websites', fn ($query) => $query->where('is_published', 1)),
                        false: fn (Builder $query) => $query->whereDoesntHave('websites', fn ($query) => $query->where('is_published', 1))
                    ),

                Filter::make('withoutWebsites')
                    ->label('Without Websites')
                    ->query(fn (Builder $query): Builder => $query->whereDoesntHave('websites')),

                Filter::make('isDemo')
                    ->label('Demo Users')
                    ->query(function (Builder $query): Builder {
                        return $query->where(function ($query) {
                            $query->where('demo_started_at', '!=', null)
                                ->orWhere('demo_expired', 1);
                        })
                        ->whereDoesntHave('orders')
                        ->whereDoesntHave('subscriptionManual')
                        ->whereDoesntHave('subscriptionStripe');
                    }),

                Filter::make('paymentsAt')
                    ->form([
                        Forms\Components\DatePicker::make('payments_at')
                            ->label('Payments Date')
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        if (isset($data['payments_at'])) {
                            $paymentsAt = Carbon::parse(strtotime($data['payments_at']));
                            $fromDate = $paymentsAt->format('Y-m-d') . ' 00:00:01';
                            $toDate = $paymentsAt->format('Y-m-d') . ' 23:59:59';
                            $orderTable = app(Order::class)->getTable();

                            $query->whereHas('orders', function ($query) use ($fromDate, $toDate, $orderTable) {
                                $query->where($orderTable . '.created_at', '>', $fromDate)
                                    ->where($orderTable . '.created_at', '<', $toDate)
                                    ->where($orderTable . '.is_paid', 1);
                            });
                        }
                        return $query;
                    }),

                Filter::make('userId')
                    ->form([
                        Forms\Components\TextInput::make('user_id')
                            ->label('User ID')
                            ->numeric()
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        if (isset($data['user_id'])) {
                            $query->where('id', $data['user_id']);
                        }
                        return $query;
                    }),
            ])
            ->groups([
                Tables\Grouping\Group::make('email')
                    ->label('Email'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Action::make('sendForgotPassword')
                    ->label('Send Reset Link')
                    ->icon('heroicon-o-envelope')
                    ->action(fn (WebsiteUser $record) => static::sendPasswordResetLink($record))
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->headerActions([
                Tables\Actions\ExportAction::make('exportWebsites')
                    ->label('Export Websites')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->exporter(WebsiteExport::class)
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListWebsiteUsers::route('/'),
            'create' => Pages\CreateWebsiteUser::route('/create'),
            'edit' => Pages\EditWebsiteUser::route('/{record}/edit'),
        ];
    }
}
