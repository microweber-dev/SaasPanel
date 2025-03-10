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
