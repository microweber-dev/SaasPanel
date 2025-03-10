<?php

namespace Modules\SaasPanel\Http\Livewire\Admin;

use LivewireUI\Modal\ModalComponent;
use Modules\SaasPanel\Models\Website;
use Modules\SaasPanel\Models\WebsiteUser;

class WebsiteTransferModal extends ModalComponent
{
    public $transferToEmail = '';
    public $userId = 0;
    public $websiteId = 0;
    public $website = [];
    public function mount($websiteId = 0)
    {
        $this->websiteId = $websiteId;

        $findWebsite = Website::where('id', $websiteId)->first();
        if ($findWebsite) {
            $this->userId = $findWebsite->user_id;
            $this->website = $findWebsite->toArray();
        }
    }

    public function transfer()
    {
        $this->validate([
            'transferToEmail' => 'required|email',
        ]);

        $transferToEmail = $this->transferToEmail;
        $newUserOwner = WebsiteUser::where('email', $transferToEmail)->first();
        if (!$newUserOwner) {
           $this->addError('transferToEmail', 'User with this email does not exist');
            return;
        }

        $findWebsite = Website::where('id', $this->websiteId)->first();
        if ($findWebsite) {
            $findWebsite->transferWebsite($newUserOwner->id);
        }

        $this->emit('websiteTransferModalClosed');
        $this->closeModal();
    }

    public function render()
    {
        return view('panel::admin.livewire.website-transfer-modal');
    }

}
