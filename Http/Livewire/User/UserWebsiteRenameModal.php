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

class UserWebsiteRenameModal extends ModalComponent
{
    public $websiteId = [];
    public $name = '';

    public function confirm()
    {
        $this->validate([
            'name' => 'required|min:3|max:255',
        ]);

        $findWebsite = Website::where('id', $this->websiteId)->first();
        if ($findWebsite) {

            $findWebsite->name = $this->name;
            $findWebsite->save();

            $this->emit('openModal', 'user-success-modal', [
                'title' => 'Success',
                'message' => 'Website is renamed successfully'
            ]);
            $this->emit('refreshUserWebsites');
            return;
        }
    }

    public function mount()
    {
        $findWebsite = Website::where('id', $this->websiteId)->first();
        if ($findWebsite) {
            $this->name = $findWebsite->name;
        }
    }

    public function render()
    {
        return view('panel::user.livewire.modals.website-rename-modal');
    }
}
