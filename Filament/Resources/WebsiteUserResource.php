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

    protected static function handleSubscriptionUpdate(WebsiteUser $user, array $data): void
    {
        if ($data['activeSubscriptionId'] == 'no_plan') {
            $findSubscriptionManual = \Modules\SaasBilling\Models\SubscriptionManual::where('user_id', $user->id)->first();
            if ($findSubscriptionManual) {
                $findSubscriptionManual->delete();
            }
        } else if ($data['activeSubscriptionId'] == 'free_trial') {
            $activeSubscription = getUserActiveSubscriptionPlanBySKU($user->id, 'hosting');
            if (!$activeSubscription) {
                $findSubscriptionManual = \Modules\SaasBilling\Models\SubscriptionManual::where('user_id', $user->id)->first();
                if ($findSubscriptionManual) {
                    $findSubscriptionManual->delete();
                }

                $user->demo_expired = null;
                $user->demo_expired_at = null;
                $user->demo_started_at = null;
                $user->save();

                \Modules\SaasPanel\UserDemo::activate($user->id);
            }
        } else {
            $findSubscriptionPlan = \Modules\SaasBilling\Models\SubscriptionPlan::where('id', $data['activeSubscriptionId'])->first();
            if ($findSubscriptionPlan) {
                $findSubscriptionManual = \Modules\SaasBilling\Models\SubscriptionManual::where('user_id', $user->id)->first();
                if ($findSubscriptionManual) {
                    $findSubscriptionManual->auto_activate_free_trial_after_date = $data['autoActivateFreeTrialAfterDate'];
                    $findSubscriptionManual->activate_free_trial_after_date = $data['activateFreeTrialAfterDate'];
                    $findSubscriptionManual->subscription_plan_id = $data['activeSubscriptionId'];
                    $findSubscriptionManual->save();
                } else {
                    $newSubscriptionManual = new \Modules\SaasBilling\Models\SubscriptionManual();
                    $newSubscriptionManual->auto_activate_free_trial_after_date = $data['autoActivateFreeTrialAfterDate'];
                    $newSubscriptionManual->activate_free_trial_after_date = $data['activateFreeTrialAfterDate'];
                    $newSubscriptionManual->user_id = $user->id;
                    $newSubscriptionManual->subscription_plan_id = $data['activeSubscriptionId'];
                    $newSubscriptionManual->save();
                }
            }
        }

        Notification::make()
            ->title('Success')
            ->body('Subscription updated successfully')
            ->success()
            ->send();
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
                    ->action(fn (WebsiteUser $record) => static::sendPasswordResetLink($record)),
                Action::make('editSubscription')
                    ->label('Edit Subscription')
                    ->icon('heroicon-o-credit-card')
                    ->modalHeading('Edit User Subscription')
                    ->form([
                        Forms\Components\Select::make('activeSubscriptionId')
                            ->label('Subscription Plan')
                            ->default(function (WebsiteUser $record) {
                                $subscriptionManual = \Modules\SaasBilling\Models\SubscriptionManual::where('user_id', $record->id)->first();
                                return $subscriptionManual ? $subscriptionManual->subscription_plan_id : 'no_plan';
                            })
                            ->options(function () {
                                $plans = \Modules\SaasBilling\Models\SubscriptionPlan::all();
                                $options = [
                                    'no_plan' => 'No Plan',
                                    'free_trial' => 'Free Trial'
                                ];
                                foreach ($plans as $plan) {
                                    $options[$plan->id] = $plan->name;
                                }
                                return $options;
                            })
                            ->required(),
                        Forms\Components\Toggle::make('autoActivateFreeTrialAfterDate')
                            ->label('Auto Activate Free Trial After Date')
                            ->default(function (WebsiteUser $record) {
                                $subscriptionManual = \Modules\SaasBilling\Models\SubscriptionManual::where('user_id', $record->id)->first();
                                return $subscriptionManual ? $subscriptionManual->auto_activate_free_trial_after_date : false;
                            })
                            ->live()
                            ->default(false),
                        Forms\Components\DatePicker::make('activateFreeTrialAfterDate')
                            ->label('Activate Free Trial After Date')
                            ->default(function (WebsiteUser $record) {
                                $subscriptionManual = \Modules\SaasBilling\Models\SubscriptionManual::where('user_id', $record->id)->first();
                                return $subscriptionManual ? $subscriptionManual->activate_free_trial_after_date : null;
                            })
                            ->visible(fn (callable $get) => $get('autoActivateFreeTrialAfterDate')),
                    ])
                    ->action(fn (array $data, WebsiteUser $record) => static::handleSubscriptionUpdate($record, $data))
                    ->modalSubmitActionLabel('Save Changes')
                    ->modalCancelActionLabel('Cancel')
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
