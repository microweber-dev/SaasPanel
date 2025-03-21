<?php

namespace Modules\SaasPanel\Filament\Resources;

use Modules\SaasPanel\Filament\Resources\WebsiteServerAccountResource\Pages;
use Modules\SaasPanel\Filament\Resources\WebsiteServerAccountResource\RelationManagers;
use Modules\SaasPanel\Models\WebsiteServerAccount;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;

class WebsiteServerAccountResource extends Resource
{
    protected static ?string $model = WebsiteServerAccount::class;

    protected static ?string $pluralLabel = 'Server Accounts';

    protected static ?int $navigationSort = 4;

    protected static ?string $navigationIcon = 'heroicon-o-server';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('server.name')->label('Website Server ID'),
                Forms\Components\TextInput::make('website.name')->label('Website ID'),
                Forms\Components\TextInput::make('template.name')->label('Website Template ID'),
                Forms\Components\TextInput::make('user_id')->label('User ID'),
                Forms\Components\TextInput::make('domain')->label('Domain'),
                Forms\Components\Select::make('status')->options([
                    'active' => 'Active',
                    'inactive' => 'Inactive',
                ])->label('Status'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('domain')->label('Domain'),
                Tables\Columns\TextColumn::make('status')->label('Status'),
                Tables\Columns\TextColumn::make('website.name')->label('Website Name'),
                Tables\Columns\TextColumn::make('user.username')->label('User Name'),
                Tables\Columns\TextColumn::make('server.name')->label('Server'),
                Tables\Columns\TextColumn::make('serverPlan.name')->label('Server Plan'),
                Tables\Columns\TextColumn::make('template.name')->label('Template'),
                Tables\Columns\TextColumn::make('created_at')->label('Created At'),
            ])
            ->filters([
                //
            ])
            ->actions([
//                Tables\Actions\EditAction::make(),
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
            'index' => Pages\ListWebsiteServerAccounts::route('/'),
            // 'create' => Pages\CreateWebsiteServerAccount::route('/create'),
            // 'edit' => Pages\EditWebsitServerAccount::route('/{record}/edit'),
        ];
    }
}
