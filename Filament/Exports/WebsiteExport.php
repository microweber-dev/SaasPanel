<?php

namespace Modules\SaasPanel\Filament\Exports;

use Filament\Actions\Exports\Exporter;
use Filament\Actions\Exports\Models\Export;
use Illuminate\Database\Eloquent\Collection;
use Modules\SaasPanel\Models\WebsiteUser;
use Modules\SaasPanel\Models\Website;

class WebsiteExport extends Exporter 
{
    protected function getRows(): Collection
    {
        $websiteUsers = WebsiteUser::query()
            ->where(function ($query) {
                $query->where('email', '!=', '__prepared_accounts_owner@microweber.bg')
                    ->where('email', '!=', '__prepared_accounts_owner__@microweber.bg');
            })
            ->get();

        $userIds = $websiteUsers->pluck('id')->toArray();
        $websites = Website::whereIn('user_id', $userIds)->get();
        $websitesMapped = $websites->groupBy('user_id');

        $exportData = collect();

        foreach ($websiteUsers as $websiteUser) {
            if (isset($websitesMapped[$websiteUser->id])) {
                foreach ($websitesMapped[$websiteUser->id] as $website) {
                    $exportData->push([
                        'website_user_id' => $website->user_id,
                        'website_user_email' => $websiteUser->email,
                        'website_id' => $website->id,
                        'website_created_at' => $website->created_at->format('Y-m-d H:i:s'),
                        'website_name' => $website->name,
                        'website_domain' => $website->domain,
                        'website_is_published' => $website->is_published,
                        'website_is_hidden' => $website->is_hidden,
                        'website_is_template_installed' => $website->is_template_installed,
                        'website_user_is_active' => $websiteUser->is_active,
                        'website_user_is_verified' => $websiteUser->is_verified
                    ]);
                }
            } else {
                $exportData->push([
                    'website_user_id' => $websiteUser->id,
                    'website_user_email' => $websiteUser->email,
                    'website_id' => '',
                    'website_created_at' => '',
                    'website_name' => 'User has no websites.',
                    'website_domain' => '',
                    'website_is_published' => '',
                    'website_is_hidden' => '',
                    'website_is_template_installed' => '',
                    'website_user_is_active' => $websiteUser->is_active,
                    'website_user_is_verified' => $websiteUser->is_verified
                ]);
            }
        }

        return $exportData;
    }

    public static function getCompletedNotificationBody(Export $export): string
    {
        return 'Your websites export has completed and is ready to download.';
    }

    public static function getColumns(): array
    {
        // TODO: Implement getColumns() method.
    }
}
