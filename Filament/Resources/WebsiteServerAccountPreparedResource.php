<?php

namespace Modules\SaasPanel\Filament\Resources;

use Modules\SaasPanel\Filament\Resources\WebsiteServerAccountPreparedResource\Pages;
use Modules\SaasPanel\Filament\Resources\WebsiteServerAccountPreparedResource\RelationManagers;
use Modules\SaasPanel\Models\WebsiteServerAccountPrepared;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class WebsiteServerAccountPreparedResource extends Resource
{
    protected static ?string $model = WebsiteServerAccountPrepared::class;

    protected static ?string $pluralLabel = 'Prepared Accounts';

    protected static ?int $navigationSort = 5;

    protected static ?string $navigationIcon = 'heroicon-o-server';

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
                // Removed EditAction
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
            'index' => Pages\ListWebsiteServerAccountPrepareds::route('/'),
//            'create' => Pages\CreateWebsiteServerAccountPrepared::route('/create'),
//            'edit' => Pages\EditWebsiteServerAccountPrepared::route('/{record}/edit'),
        ];
    }
}
