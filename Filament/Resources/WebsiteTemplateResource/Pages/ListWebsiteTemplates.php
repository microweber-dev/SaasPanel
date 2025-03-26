<?php

namespace Modules\SaasPanel\Filament\Resources\WebsiteTemplateResource\Pages;

use Modules\SaasPanel\Filament\Resources\WebsiteTemplateResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListWebsiteTemplates extends ListRecords
{
    protected static string $resource = WebsiteTemplateResource::class;

    protected function getHeaderActions(): array
    {
        return [
//            Actions\CreateAction::make(),
        ];
    }
}
