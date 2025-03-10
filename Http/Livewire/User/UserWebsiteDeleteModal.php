<?php

namespace Modules\SaasPanel\Http\Livewire\User;

use LivewireUI\Modal\ModalComponent;
use Modules\SaasPanel\Models\Website;
use Modules\SaasPanel\Models\WebsiteServerPlan;
use Modules\SaasPanel\Server\Providers\Structures\ServerAccount;
use Modules\SaasPanel\Server\Providers\Structures\ServerPlan;
use Modules\SaasPanel\Server\ServerManager;
use Modules\SaasPanel\Models\WebsiteServer;
use MicroweberPackages\User\Models\User;

class UserWebsiteDeleteModal extends ModalComponent
{
    public $website;
    public $websiteId;
    public $domain = '';
    public $confirmDomainToDelete = '';

    public function mount()
    {
        $findWebsite = Website::where('id', $this->websiteId)->first();
        if ($findWebsite) {
            $this->domain = $findWebsite->name;
        }

    }

    public function confirm()
    {
        $findWebsite = Website::where('id', $this->websiteId)->first();
        if ($findWebsite) {
            if ($this->confirmDomainToDelete == $findWebsite->name) {

                $findWebsite->terminate();

                $this->emit('refreshUserWebsites');
                $this->emit('openModal', 'user-success-modal', [
                    'title' => 'Success',
                    'message' => 'Website deleted successfully',
                ]);

            }
        }
    }

    public function render()
    {
        return view('panel::user.livewire.modals.website-delete-modal');
    }
}
