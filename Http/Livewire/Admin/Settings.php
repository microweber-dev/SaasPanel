<?php

namespace MicroweberPackages\Modules\Panel\Http\Livewire\Admin;

use Livewire\Component;
use MicroweberPackages\Modules\Panel\Server\ServerManager;
use MicroweberPackages\Modules\Panel\Models\WebsiteServer;
use MicroweberPackages\Modules\Panel\Models\WebsiteServerPlan;
use MicroweberPackages\Option\Models\Option;

class Settings extends Component
{
    public $servers;
    public $settings;
    public $hostingPlans = [];

    public function render()
    {
        $this->refreshSettings();

        $defaultWebsiteServerId = 0;
        if (isset($this->settings['default_website_server_id'])) {
            $defaultWebsiteServerId = $this->settings['default_website_server_id'];
        }

        $this->servers = WebsiteServer::all();
        $this->serverPlans = WebsiteServerPlan::where('website_server_id', $defaultWebsiteServerId)->get();

        return view('panel::admin.livewire.settings');
    }


    public function refreshWebsiteServerPlans()
    {
        if (isset($this->settings['default_website_server_id'])) {
            $defaultWebsiteServerId = $this->settings['default_website_server_id'];
            $findServer = WebsiteServer::where('id', $defaultWebsiteServerId)->first();
            if ($findServer) {
                $serverPlans = $findServer->serverManager()->getServerPlans();

                if (!empty($serverPlans)) {
                    foreach ($serverPlans as $plan) {
                        $findWebsiteServerPlan = WebsiteServerPlan::where('website_server_id', $findServer->id)->where('external_id', $plan->getExternalId())->first();
                        if (!$findWebsiteServerPlan) {
                            $newWebsiteServerPlan = new WebsiteServerPlan();
                            $newWebsiteServerPlan->website_server_id = $findServer->id;
                            $newWebsiteServerPlan->external_id = $plan->getExternalId();
                            $newWebsiteServerPlan->name = $plan->getName();
                            $newWebsiteServerPlan->description = $plan->getDescription();
                            $newWebsiteServerPlan->save();
                        } else {
                            $findWebsiteServerPlan->name = $plan->getName();
                            $findWebsiteServerPlan->description = $plan->getDescription();
                            $findWebsiteServerPlan->save();
                        }
                    }
                }
            }
        }
    }

    public function refreshSettings()
    {
        $getOptions = Option::where('option_group', 'panel')->get();
        if (!empty($getOptions)) {
            foreach ($getOptions as $option) {
                $this->settings[$option->option_key] = $option->option_value;
            }
        }
    }

    public function updatedSettings($value, $key)
    {
        save_option($key, $value, 'panel');

        $this->refreshSettings();
        $this->refreshWebsiteServerPlans();
    }
}
