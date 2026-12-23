<?php

namespace Modules\SaasPanel\Filament\Resources;

use Modules\SaasPanel\Filament\Resources\WebsiteResource\Pages;
use Modules\SaasPanel\Filament\Resources\WebsiteResource\RelationManagers;
use Modules\SaasPanel\Models\Website;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;

class WebsiteResource extends Resource
{
    protected static ?string $model = Website::class;

    protected static ?string $pluralLabel = 'Websites';

    protected static ?int $navigationSort = 3;

    protected static ?string $navigationIcon = 'heroicon-o-globe-alt';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([

            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->sortable(),
                Tables\Columns\TextColumn::make('user.username')
                    ->label('User')
                    ->searchable(),
                Tables\Columns\TextColumn::make('name')
                    ->searchable(),
                Tables\Columns\TextColumn::make('domain')
                    ->searchable(),
                Tables\Columns\TextColumn::make('domain_type')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        Website::DOMAIN_TYPE_FREE => 'info',
                        Website::DOMAIN_TYPE_CUSTOM => 'success',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('template.name')
                    ->label('Template'),
                Tables\Columns\IconColumn::make('is_template_installed')
                    ->boolean(),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        Website::STATUS_ACTIVE => 'success',
                        Website::STATUS_INACTIVE => 'danger',
                        Website::STATUS_BUILDING => 'warning',
                        Website::STATUS_SUSPENDED => 'danger',
                        Website::STATUS_TERMINATED => 'danger',
                        Website::STATUS_DELETED => 'danger',
                        Website::STATUS_PENDING => 'warning',
                        Website::STATUS_ERROR => 'danger',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->groups([
                Tables\Grouping\Group::make('user.username')
                    ->label('Username'),
            ])
            ->filters([
                //
            ])
            ->actions([

            ])
            ->bulkActions([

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
            'index' => Pages\ListWebsites::route('/')
        ];
    }
}
