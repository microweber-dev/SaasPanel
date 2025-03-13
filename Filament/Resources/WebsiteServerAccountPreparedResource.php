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
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class WebsiteServerAccountPreparedResource extends Resource
{
    protected static ?string $model = WebsiteServerAccountPrepared::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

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
                //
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
            'index' => Pages\ListWebsiteServerAccountPrepareds::route('/'),
            'create' => Pages\CreateWebsiteServerAccountPrepared::route('/create'),
            'edit' => Pages\EditWebsiteServerAccountPrepared::route('/{record}/edit'),
        ];
    }
}
