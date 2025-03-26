<?php

namespace Modules\SaasPanel\Filament\Resources;

use Modules\SaasPanel\Filament\Resources\WebsiteTemplateResource\Pages;
use Modules\SaasPanel\Filament\Resources\WebsiteTemplateResource\RelationManagers;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Modules\SaasPanel\Models\WebsiteServer;
use Modules\SaasPanel\Models\WebsiteTemplate;
use Modules\SaasPanel\WebsiteTemplates;
use Filament\Notifications\Notification;

class WebsiteTemplateResource extends Resource
{
    protected static ?string $model = WebsiteTemplate::class;

    protected static ?string $navigationIcon = 'heroicon-o-paint-brush';
    protected static ?string $pluralLabel = 'Templates';

    protected static ?int $navigationSort = 4;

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
                    ->label('#')
                    ->sortable(),
                Tables\Columns\ImageColumn::make('screenshot')
                    ->label('Screenshot')
                    ->circular()
                    ->height(100)
                    ->width(100),
                Tables\Columns\TextColumn::make('name')
                    ->label('Name')
                    ->searchable(),
                Tables\Columns\TextColumn::make('demo_url')
                    ->label('Demo')
                    ->url(fn ($record) => $record->demo_url)
                    ->openUrlInNewTab(),
                Tables\Columns\TextColumn::make('keywords')
                    ->label('Keywords')
                    ->searchable(),
//                Tables\Columns\TextColumn::make('position')
//                    ->label('Position')
//                    ->sortable(),
                Tables\Columns\ToggleColumn::make('is_disabled')
                    ->label('Status')
                    ->afterStateUpdated(function ($record, $state) {
                        $record->update(['is_disabled' => $state]);
                    }),
            ])
            ->reorderable('position')
            ->defaultSort('position', 'asc')
            ->filters([
                //
            ])
            ->actions([

            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->headerActions([
                Tables\Actions\Action::make('sync')
                    ->label('Pull updates')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->action(function () {

                        $packageManger = get_option('package_manager_url', 'panel');
                        if (empty(trim($packageManger))) {
                            Notification::make()
                                ->title('Package manager URL is not set')
                                ->danger()
                                ->send();
                            return;
                        }

                        $defaultWebsiteServerId = get_option('default_website_server_id', 'panel');
                        $findWebsiteServer = WebsiteServer::where('id', $defaultWebsiteServerId)->first();
                        if ($findWebsiteServer == null) {
                            Notification::make()
                                ->title('Default website server is not set')
                                ->danger()
                                ->send();
                            return;
                        }

                        $websiteTemplates = new WebsiteTemplates();
                        $websiteTemplates->pullUpdates();

                        Notification::make()
                            ->title('Templates updated successfully')
                            ->success()
                            ->send();
                    }),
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
            'index' => Pages\ListWebsiteTemplates::route('/'),
//            'create' => Pages\CreateWebsiteTemplate::route('/create'),
//            'edit' => Pages\EditWebsiteTemplate::route('/{record}/edit'),
        ];
    }
}
