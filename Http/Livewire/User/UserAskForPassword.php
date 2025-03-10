<?php

namespace MicroweberPackages\Modules\Panel\Http\Livewire\User;

use LivewireUI\Modal\ModalComponent;

class UserAskForPassword extends ModalComponent
{
    public $action = '';
    public $data = [];
    public $password = '';

    public $listeners = [
        'closeUserAskForPasswordModal' => 'closeModal',
    ];

    public function render()
    {
        return view('panel::user.livewire.modals.ask-for-password-modal');
    }

    public function confirm()
    {
        if (empty(trim($this->password))) {
            $this->dispatchBrowserEvent('failedPasswordConfirm');
            $this->addError('password', 'Password is required');
            return;
        }

        $user = auth()->user();

        if (!\Hash::check($this->password, $user->password)) {
            $this->dispatchBrowserEvent('failedPasswordConfirm');
            $this->addError('password', 'Password is incorrect');
            return;
        }

        $this->closeModal();
        if ($this->action) {
            $this->emit($this->action, $this->data);
        }
    }
}
