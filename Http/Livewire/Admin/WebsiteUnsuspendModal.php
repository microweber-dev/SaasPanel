<?php

namespace Modules\SaasPanel\Http\Livewire\Admin;

use LivewireUI\Modal\ModalComponent;
use Modules\SaasPanel\Models\Website;
use Modules\SaasPanel\Models\WebsiteServerPlan;
use Modules\SaasPanel\Server\Providers\Structures\ServerAccount;
use Modules\SaasPanel\Server\Providers\Structures\ServerPlan;
use Modules\SaasPanel\Server\ServerManager;
use Modules\SaasPanel\Models\WebsiteServer;
use MicroweberPackages\User\Models\User;

class WebsiteUnsuspendModal extends ModalComponent
{
    public $websiteId;

    public $listeners = [
        'closeSuccessModal' => 'closeModal',
        'closeErrorModal' => 'closeModal',
        'websiteSuspend' => 'websiteSuspendExecute'
    ];

    public function confirm()
    {
        $findWebsite = Website::where('id', $this->websiteId)->first();
        if ($findWebsite) {
            $findWebsite->unsuspend();
            $this->closeModal();
        }
    }

    public function render()
    {
        return view('panel::admin.livewire.website-unsuspend-modal');
    }
}
