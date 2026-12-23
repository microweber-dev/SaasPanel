<?php

namespace Modules\SaasPanel\Filament\Admin\Resources\WebsiteResource\Pages;

use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Modules\SaasPanel\Filament\Admin\Resources\WebsiteResource;

class EditWebsite extends EditRecord
{
    protected static string $resource = WebsiteResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
