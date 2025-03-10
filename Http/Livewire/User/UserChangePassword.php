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

class UserChangePassword extends ModalComponent
{

    public $currentPassword = '';
    public $newPassword = '';
    public $newPasswordConfirmation = '';

    public function save()
    {
        $userId = user_id();
        $user = User::where('id', user_id())->first();
        if (!empty($user)) {
            $this->validate([
                'currentPassword' => 'required|min:6',
                'newPassword' => 'required|min:6',
                'newPasswordConfirmation' => 'required|min:6|same:newPassword',
            ]);

            if ($this->currentPassword == $this->newPassword) {
                $this->emit('openModal', 'user-error-modal', [
                    'title' => 'Error',
                    'message' => 'New password must be different from current password',
                ]);
                return;
            }

            if (!\Illuminate\Support\Facades\Hash::check($this->currentPassword, $user->password)) {
                $this->emit('openModal', 'user-error-modal', [
                    'title' => 'Error',
                    'message' => 'Current password is not correct',
                ]);
                return;
            }

            $user->update([
                'password' => \Illuminate\Support\Facades\Hash::make($this->newPassword)
            ]);

            app()->user_manager->make_logged($user->id);

            $this->emit('openModal', 'user-success-modal', [
                'title' => 'Success',
                'message' => 'User password updated successfully',
            ]);
        }

    }

    public function render()
    {
        return view('panel::user.livewire.user-change-password');
    }

}
