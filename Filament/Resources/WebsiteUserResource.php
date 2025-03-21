<?php

namespace Modules\SaasPanel\Filament\Resources;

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
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\DB;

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
            ])
            ->defaultSort('id', 'desc')
            ->filters([
                //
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
