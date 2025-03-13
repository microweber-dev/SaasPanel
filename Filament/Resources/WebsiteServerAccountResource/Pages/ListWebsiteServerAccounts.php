<?php

namespace Modules\SaasPanel\Filament\Resources\WebsiteServerAccountResource\Pages;

use Modules\SaasPanel\Filament\Resources\WebsiteServerAccountResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListWebsiteServerAccounts extends ListRecords
{
    protected static string $resource = WebsiteServerAccountResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
