<?php

namespace Modules\SaasPanel\Filament\Resources\WebsiteServerAccountResource\Pages;

use Modules\SaasPanel\Filament\Resources\WebsiteServerAccountResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditWebsiteServerAccount extends EditRecord
{
    protected static string $resource = WebsiteServerAccountResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
