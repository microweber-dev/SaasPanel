<?php

namespace Modules\SaasPanel\Filament\Pages;

use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Pages\Page;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\DB;
use MicroweberPackages\Option\Models\Option;
use Modules\SaasPanel\Models\WebsiteServer;
use Modules\SaasPanel\Models\WebsiteServerPlan;
use Illuminate\Support\Str;

class Settings extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationGroup = 'SaaS';

    protected static string $view = 'modules.saaspanel::filament.pages.settings';

    protected static ?string $slug = 'saas-panel-settings';

    public ?array $data = [];

    public function mount(): void
    {
        $this->data = $this->getFormDefaults();
    }

    public function form(Form $form): Form
    {
        return $form
            ->statePath('data')
            ->schema([
                Section::make('Server Settings')
                    ->schema([
                        Select::make('default_website_server_id')
                            ->label('Build Websites with')
                            ->options(WebsiteServer::query()->pluck('name', 'id'))
                            ->placeholder('Select server')
                            ->live()
                            ->afterStateUpdated(fn () => $this->refreshWebsiteServerPlans()),

                        Select::make('default_website_server_plan_id')
                            ->label('Default Server Plan')
                            ->options(fn () => $this->getServerPlans())
                            ->visible(fn (callable $get) => Str::length($get('default_website_server_id')) > 0)
                    ]),

                Section::make('Domain Settings')
                    ->schema([
                        TextInput::make('website_free_sub_domains')
                            ->label('Website Free Domains')
                            ->helperText('Domains must be separated with comma. (.yoursite.com, .mysite.com)')
                    ]),

                Section::make('Brand Settings')
                    ->schema([
                        TextInput::make('brand_name')
                            ->label('Brand Name')
                            ->helperText('Your brand name'),

                        TextInput::make('cname_dns')
                            ->label('CNAME DNS')
                            ->helperText('Your CNAME DNS (e.g. sites.microweberdns.com)'),

                        TextInput::make('support_url')
                            ->label('Support URL')
                            ->helperText('Your support URL (e.g. https://yourdomain.com/support)'),

                        TextInput::make('support_email')
                            ->label('Support Email')
                            ->helperText('Your support email (e.g. info@support.com)'),

                        TextInput::make('package_manager_url')
                            ->label('Package Manager URL')
                            ->helperText('Your package manager URL (e.g. https://yourdomain.com/package-manager)')
                    ]),

                Section::make('Script Injection')
                    ->schema([
                        Textarea::make('inject_script_user_website_admin_panel')
                            ->label('Inject Scripts in User Website (Admin Panel)')
                            ->helperText('You can include analytics or other scripts in user website admin panel'),

                        Textarea::make('inject_script_user_website_live_edit')
                            ->label('Inject Scripts in User Website (LiveEdit)')
                            ->helperText('You can include analytics or other scripts in user website live edit'),

                        Textarea::make('inject_script_user_website_frontend')
                            ->label('Inject Scripts in User Website (Frontend)')
                            ->helperText('You can include analytics or other scripts in user website frontend'),

                        Textarea::make('inject_script_user_website_frontend_logged')
                            ->label('Inject Scripts in User Website (Frontend When Logged)')
                            ->helperText('You can include analytics or other scripts in user frontend when logged'),

                        Textarea::make('inject_script_external_ads_user_website_frontend')
                            ->label('Inject Scripts External Ads in User Website')
                            ->helperText('You can include analytics or other scripts in user frontend')
                    ]),

                Section::make('Odoo CRM Settings')
                    ->schema([
                        TextInput::make('odoo_crm_url')
                            ->label('Odoo CRM URL'),

                        TextInput::make('odoo_crm_username')
                            ->label('Odoo CRM Username'),

                        TextInput::make('odoo_crm_password')
                            ->label('Odoo CRM Password')
                            ->password(),

                        TextInput::make('odoo_database_name')
                            ->label('Odoo Database Name')
                    ]),

                Section::make('FAQ')
                    ->schema([
                        Textarea::make('faq')
                            ->label('FAQ Details')
                    ])
            ]);
    }

    public function getFormDefaults(): array
    {
        $settings = Option::query()
            ->where('option_group', 'panel')
            ->pluck('option_value', 'option_key')
            ->toArray();

        return $settings;
    }

    public function save(): void
    {
        $data = $this->form->getState();

        foreach ($data as $key => $value) {
            save_option($key, $value, 'panel');
        }

        Notification::make()
            ->success()
            ->title('Settings saved successfully.')
            ->send();
    }

    protected function getServerPlans(): array
    {
        if (!isset($this->data['default_website_server_id'])) {
            return [];
        }
        if (!$this->data['default_website_server_id']) {
            return [];
        }

        return WebsiteServerPlan::where('website_server_id', $this->data['default_website_server_id'])
            ->pluck('name', 'id')
            ->toArray();
    }

    public function refreshWebsiteServerPlans(): void
    {
        if (!$this->data['default_website_server_id']) {
            return;
        }

        $server = WebsiteServer::find($this->data['default_website_server_id']);
        if (!$server) {
            return;
        }

        $serverPlans = $server->serverManager()->getServerPlans();

        foreach ($serverPlans as $plan) {
            WebsiteServerPlan::updateOrCreate(
                [
                    'website_server_id' => $server->id,
                    'external_id' => $plan->getExternalId()
                ],
                [
                    'name' => $plan->getName(),
                    'description' => $plan->getDescription()
                ]
            );
        }
    }
}
