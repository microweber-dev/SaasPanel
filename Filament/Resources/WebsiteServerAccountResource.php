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

class WebsiteServerAccountResource extends Resource
{
    protected static ?string $model = WebsiteServerAccount::class;
    protected static ?string $navigationGroup = 'SaaS Panel';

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
                Tables\Columns\TextColumn::make('website_name')->label('Website Name'),
                Tables\Columns\TextColumn::make('user')->label('User'),
                Tables\Columns\TextColumn::make('domain')->label('Domain'),
                Tables\Columns\TextColumn::make('server')->label('Server'),
                Tables\Columns\TextColumn::make('server_plan')->label('Server Plan'),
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
