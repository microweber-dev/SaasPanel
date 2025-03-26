<?php

namespace Modules\SaasPanel\Filament\Resources;

use Modules\SaasPanel\Filament\Resources\WebsiteServerResource\Pages;
use Modules\SaasPanel\Filament\Resources\WebsiteServerResource\RelationManagers;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Forms\Components\Actions;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Actions\BulkActionGroup;
use Filament\Tables\Actions\DeleteBulkAction;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Modules\SaasPanel\Models\WebsiteServer;
use Filament\Notifications\Notification;
use Modules\SaasPanel\Server\ServerManager;

class WebsiteServerResource extends Resource
{
    protected static ?string $model = WebsiteServer::class;

    protected static ?string $navigationIcon = 'heroicon-o-server';

    protected static ?string $pluralLabel = 'Hosting Servers';

    protected static ?int $navigationSort = 5;

//    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('type')
                    ->label('Type')
                    ->options([
                        'phyre' => 'Phyre',
                        'whmcs' => 'WHMCS',
                        'plesk' => 'Plesk',
                        'cpanel' => 'cPanel',
                    ])
                    ->required()
                    ->placeholder('Select Provider')
                    ->live(),

                Forms\Components\TextInput::make('name')
                    ->label('Name')
                    ->required()
                    ->maxLength(255),

                Forms\Components\Section::make('Provider Details')
                    ->schema([
                        Forms\Components\TextInput::make('settings.endpoint')
                            ->label('Endpoint URL')
                            ->required(),

                        Forms\Components\TextInput::make('settings.ipAddress')
                            ->label('IP Address')
                            ->required(),

                        Forms\Components\TextInput::make('settings.username')
                            ->label('Username')
                            ->required(),

                        Forms\Components\TextInput::make('settings.password')
                            ->label('Password')
                            ->password()
                            ->required(),

                        Forms\Components\Actions::make([
                            Forms\Components\Actions\Action::make('testConnection')
                                ->label('Test Connection')
                                ->action(function (Forms\Get $get) {
                                    $type = $get('type');
                                    $settings = $get('settings');

                                    if (!isset($settings['endpoint'])) {
                                        Notification::make()
                                            ->title('Endpoint missing')
                                            ->danger()
                                            ->send();
                                        return;
                                    }

                                    if (!isset($settings['username'])) {
                                        Notification::make()
                                            ->title('Username missing')
                                            ->danger()
                                            ->send();
                                        return;
                                    }

                                    if (!isset($settings['password'])) {
                                        Notification::make()
                                            ->title('Password missing')
                                            ->danger()
                                            ->send();
                                        return;
                                    }

                                    $hm = new ServerManager();
                                    $hm->setProvider($type);
                                    $hm->setEndpoint($settings['endpoint']);
                                    $hm->setUsername($settings['username']);
                                    $hm->setPassword($settings['password']);

                                    $test = $hm->testConnection();

                                    if ($test) {
                                        Notification::make()
                                            ->title('Connected!')
                                            ->success()
                                            ->send();
                                    } else {
                                        Notification::make()
                                            ->title('Can\'t connect!')
                                            ->danger()
                                            ->send();
                                    }
                                })
                                ->visible(fn (Forms\Get $get): bool => in_array($get('type'), ['phyre', 'whmcs', 'plesk', 'cpanel']))
                        ])
                    ])
                    ->visible(fn (Forms\Get $get): bool => in_array($get('type'), ['phyre', 'whmcs', 'plesk', 'cpanel']))
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Name')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('ipAddress')
                    ->label('IP Address')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('type')
                    ->label('Type')
                    ->searchable()
                    ->sortable()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'phyre' => 'Phyre',
                        'whmcs' => 'WHMCS',
                        'plesk' => 'Plesk',
                        'cpanel' => 'cPanel',
                        default => $state,
                    }),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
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
            'index' => Pages\ListWebsiteServers::route('/'),
            'create' => Pages\CreateWebsiteServer::route('/create'),
            'edit' => Pages\EditWebsiteServer::route('/{record}/edit'),
        ];
    }
}
