<?php

namespace Modules\SaasPanel\Http\Livewire\User;

use Illuminate\Support\Carbon;
use LivewireUI\Modal\ModalComponent;
use MicroweberPackages\Billing\Models\SubscriptionPlan;
use MicroweberPackages\Billing\SubscriptionManager;
use Modules\SaasPanel\UserDemo;
use MicroweberPackages\User\Models\User;

class UserActivateFreeTrial extends ModalComponent
{
    public function activate()
    {
        $activateDemo = UserDemo::activate(user_id());
        if ($activateDemo) {
            $this->emit('refreshUserPlans');
            $this->closeModal();
        }
    }

    public function render()
    {
        return view('panel::user.livewire.modals.activate-free-trial-modal');
    }
}
