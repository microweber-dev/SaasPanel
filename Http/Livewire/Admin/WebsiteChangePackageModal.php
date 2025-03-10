<?php

namespace MicroweberPackages\Modules\Panel\Http\Livewire\Admin;

use LivewireUI\Modal\ModalComponent;
use MicroweberPackages\Modules\Panel\Models\Website;
use MicroweberPackages\Modules\Panel\Models\WebsiteServerPlan;
use MicroweberPackages\Modules\Panel\Server\Providers\Structures\ServerAccount;
use MicroweberPackages\Modules\Panel\Server\Providers\Structures\ServerPlan;
use MicroweberPackages\Modules\Panel\Server\ServerManager;
use MicroweberPackages\Modules\Panel\Models\WebsiteServer;
use MicroweberPackages\User\Models\User;

class WebsiteChangePackageModal extends ModalComponent
{
    public $websiteIds = [];
    public $websiteServerPlanId;

    public $serverPlans = [];

    public $listeners = [
        'closeSuccessModal' => 'closeModal',
        'closeErrorModal' => 'closeModal',
        'bulkChangePackage' => 'bulkChangePackageExecute',
    ];

    public function confirm()
    {
        $this->emit('openModal', 'admin-ask-for-password', [
            'action' => 'bulkChangePackage'
        ]);
    }

    public function bulkChangePackageExecute($eventData)
    {
        if (!empty($this->websiteIds)) {

            $defaultWebsiteServerId = get_option('default_website_server_id', 'panel');
            $findWebsiteServer = WebsiteServer::where('id', $defaultWebsiteServerId)->first();
            if ($findWebsiteServer == null) {
                return [
                    'error' => 'No default website server found, please set one in the panel settings'
                ];
            }

            foreach ($this->websiteIds as $websiteId) {

                $findWebsiteServerPlan = WebsiteServerPlan::where('id', $this->websiteServerPlanId)->first();
                if (!$findWebsiteServerPlan) {
                    continue;
                }

                $findWebsite = Website::where('id', $websiteId)->first();
                if ($findWebsite) {
                    $findUser = User::where('id', $findWebsite->user_id)->first();

                    $findCustomerAccountByEmail = $findWebsiteServer->serverManager()->findCustomerAccountByEmail($findUser->email);

                    $serverAccount = new ServerAccount();
                    $serverAccount->setCustomerAccount($findCustomerAccountByEmail);
                    $serverAccount->setDomain($findWebsite->domain);

                    $serverPlan = new ServerPlan();
                    $serverPlan->setExternalId($findWebsiteServerPlan->external_id);
                    $serverPlan->setName($findWebsiteServerPlan->name);
                    $serverPlan->setDescription($findWebsiteServerPlan->description);

                    $changePackage = $findWebsiteServer->serverManager()->changeServerAccountPlan($serverAccount, $serverPlan);

                }

            }
        }

        $this->emit('openModal', 'admin-success-modal', [
            'emitAfterClose' => 'closeSuccessModal',
            'title' => 'Success',
            'message' => 'Package changed successfully'
        ]);
    }

    public function render()
    {
        $defaultWebsiteServerId = get_option('default_website_server_id', 'panel');
        $this->serverPlans = WebsiteServerPlan::where('website_server_id', $defaultWebsiteServerId)->get();

        return view('panel::admin.livewire.website-change-package-modal');
    }
}