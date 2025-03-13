<?php

namespace Modules\SaasPanel\Filament\Resources\WebsiteServerAccountPreparedResource\Pages;

use Modules\SaasPanel\Filament\Resources\WebsiteServerAccountPreparedResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditWebsiteServerAccountPrepared extends EditRecord
{
    protected static string $resource = WebsiteServerAccountPreparedResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
