<?php

namespace Modules\SaasPanel\Filament\Resources\WebsiteServerResource\Pages;

use Modules\SaasPanel\Filament\Resources\WebsiteServerResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditWebsiteServer extends EditRecord
{
    protected static string $resource = WebsiteServerResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
