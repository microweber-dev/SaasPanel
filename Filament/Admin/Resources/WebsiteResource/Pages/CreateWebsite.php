<?php

namespace Modules\SaasPanel\Filament\Admin\Resources\WebsiteResource\Pages;

use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;
use Modules\SaasPanel\Filament\Admin\Resources\WebsiteResource;
use Modules\SaasPanel\Services\WebsiteProvisioner;

class CreateWebsite extends CreateRecord
{
    protected static string $resource = WebsiteResource::class;

    /**
     * Provision through the Virtualmin plugin API instead of a plain insert.
     */
    protected function handleRecordCreation(array $data): Model
    {
        return app(WebsiteProvisioner::class)->provision([
            'subdomain' => $data['free_domain_name'] ?? '',
            'name' => $data['name'] ?? null,
            'template' => $data['template_name'] ?? null,
            'db_driver' => $data['db_driver'] ?? null,
            'install_type' => $data['install_type'] ?? null,
        ]);
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
