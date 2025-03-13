<?php

namespace Modules\SaasPanel\Filament\Resources\WebsiteTemplateResource\Pages;

use Modules\SaasPanel\Filament\Resources\WebsiteTemplateResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditWebsiteTemplate extends EditRecord
{
    protected static string $resource = WebsiteTemplateResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
