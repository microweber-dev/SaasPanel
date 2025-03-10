<?php

namespace Modules\SaasPanel\Http\Livewire\User;

use LivewireUI\Modal\ModalComponent;

class UserLogoutModal extends ModalComponent
{

    public function confirm()
    {
        logout();
        return redirect(site_url());
    }

    public function render()
    {
        return view('panel::user.livewire.modals.user-logout-modal');
    }

}
