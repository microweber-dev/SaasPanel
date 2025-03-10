<?php

namespace MicroweberPackages\Modules\Panel\Http\Livewire\User;

use LivewireUI\Modal\ModalComponent;

class UserSuccessModal extends ModalComponent
{
    public $title = 'Success!';
    public $message = 'Action completed successfully!';

    public function render()
    {
        return view('panel::user.livewire.modals.success-modal');
    }

}