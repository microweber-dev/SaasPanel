<?php

namespace Modules\SaasPanel\Filament\Resources\WebsiteResource\Pages;

use Modules\SaasPanel\Filament\Resources\WebsiteResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditWebsite extends EditRecord
{
    protected static string $resource = WebsiteResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
