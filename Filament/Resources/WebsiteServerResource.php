<?php

namespace Modules\SaasPanel\Filament\Resources;

use Modules\SaasPanel\Filament\Resources\WebsiteServerResource\Pages;
use Modules\SaasPanel\Filament\Resources\WebsiteServerResource\RelationManagers;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Modules\SaasPanel\Models\WebsiteServer;

class WebsiteServerResource extends Resource
{
    protected static ?string $model = WebsiteServer::class;

//    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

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
            'index' => Pages\ListWebsiteServers::route('/'),
            'create' => Pages\CreateWebsiteServer::route('/create'),
            'edit' => Pages\EditWebsiteServer::route('/{record}/edit'),
        ];
    }
}
