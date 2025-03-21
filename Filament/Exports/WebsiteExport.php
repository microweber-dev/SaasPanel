<?php

namespace Modules\SaasPanel\Filament\Exports;

use Filament\Actions\Exports\Exporter;
use Filament\Actions\Exports\Models\Export;
use Illuminate\Database\Eloquent\Collection;
use Modules\SaasPanel\Models\WebsiteUser;
use Modules\SaasPanel\Models\Website;
use Filament\Actions\Exports\ExportColumn;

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
        return [
            ExportColumn::make('website_user_id')
                ->label('User ID'),
            ExportColumn::make('website_user_email')
                ->label('User Email'),
            ExportColumn::make('website_id')
                ->label('Website ID'),
            ExportColumn::make('website_created_at')
                ->label('Website Created At'),
            ExportColumn::make('website_name')
                ->label('Website Name'),
            ExportColumn::make('website_domain')
                ->label('Website Domain'),
            ExportColumn::make('website_is_published')
                ->label('Is Published'),
            ExportColumn::make('website_is_hidden')
                ->label('Is Hidden'),
            ExportColumn::make('website_is_template_installed')
                ->label('Is Template Installed'),
            ExportColumn::make('website_user_is_active')
                ->label('User Is Active'),
            ExportColumn::make('website_user_is_verified')
                ->label('User Is Verified'),
        ];
    }

    public static function shouldQueue(): bool
    {
        return false; 
    }
}
