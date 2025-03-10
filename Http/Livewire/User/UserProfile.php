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

class UserProfile extends ModalComponent
{
    public $firstName;
    public $lastName;
    public $email;
    public $phone;

    public $changePasswordForm = false;
    public $currentPassword = '';
    public $newPassword = '';
    public $newPasswordConfirmation = '';

    public function toggleChangePasswordForm()
    {
        $this->changePasswordForm = !$this->changePasswordForm;
    }

    public function save()
    {
        $this->validate([
            'firstName' => 'required|min:3',
            'lastName' => 'required|min:3',
        ]);

        $userId = user_id();

        // Change profile data
        $user = User::find($userId);
        $user->first_name = $this->firstName;
        $user->last_name = $this->lastName;
        if (!empty($this->phone)) {
            $user->phone = $this->phone;
        }
        $user->save();


        // Change password
        $changePassword = false;
        if ($this->changePasswordForm) {
            if (!empty($this->newPassword) || !empty($this->newPasswordConfirmation)) {
                $changePassword = true;
            }
        }
        if ($changePassword) {
            $this->validate([
                'currentPassword' => 'required|min:6',
                'newPassword' => 'required|min:6',
                'newPasswordConfirmation' => 'required|min:6|same:newPassword',
            ]);
            $user->update([
                'password' => \Illuminate\Support\Facades\Hash::make($this->newPassword)
            ]);
            app()->user_manager->make_logged($user->id);
        }
    }

    public function mount() {

        $userId = user_id();
        $user = User::find($userId);

        $this->firstName = $user->first_name;
        $this->lastName = $user->last_name;
        $this->email = $user->email;
        $this->phone = $user->phone;
    }

    public function render()
    {
        return view('panel::user.livewire.user-profile');
    }

}
