<?php

namespace MicroweberPackages\Modules\Panel\Http\Livewire\User;

use LivewireUI\Modal\ModalComponent;
use MicroweberPackages\Modules\Panel\Models\Website;
use MicroweberPackages\Modules\Panel\Models\WebsiteServerPlan;
use MicroweberPackages\Modules\Panel\Server\Providers\Structures\ServerAccount;
use MicroweberPackages\Modules\Panel\Server\Providers\Structures\ServerPlan;
use MicroweberPackages\Modules\Panel\Server\ServerManager;
use MicroweberPackages\Modules\Panel\Models\WebsiteServer;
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