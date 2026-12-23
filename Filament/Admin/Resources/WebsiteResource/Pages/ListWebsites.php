<?php

namespace Modules\SaasPanel\Filament\Admin\Resources\WebsiteResource\Pages;

use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Modules\SaasPanel\Filament\Admin\Resources\WebsiteResource;

class ListWebsites extends ListRecords
{
    protected static string $resource = WebsiteResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->label('Create website'),
        ];
    }
}
