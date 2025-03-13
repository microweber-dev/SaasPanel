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
    protected static ?string $navigationGroup = 'SaaS Panel';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('website_server_id')->label('Website Server ID'),
                Forms\Components\TextInput::make('website_id')->label('Website ID'),
                Forms\Components\TextInput::make('website_template_id')->label('Website Template ID'),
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
                Tables\Columns\TextColumn::make('action')->label('Action'),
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
