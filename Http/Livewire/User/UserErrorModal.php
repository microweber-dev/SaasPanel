<?php

namespace MicroweberPackages\Modules\Panel\Http\Livewire\User;

use LivewireUI\Modal\ModalComponent;

class UserErrorModal extends ModalComponent
{
    public $title = 'Error!';
    public $message = 'Could not complete this action!';

    public function render()
    {
        return view('panel::user.livewire.modals.error-modal');
    }
}