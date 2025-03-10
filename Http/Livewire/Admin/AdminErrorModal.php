<?php

namespace MicroweberPackages\Modules\Panel\Http\Livewire\Admin;

use LivewireUI\Modal\ModalComponent;

class AdminErrorModal extends ModalComponent
{
    public $emitAfterClose = false;
    public $title = 'Error!';
    public $message = 'Could not complete this action!';

    public function render()
    {
        return view('panel::admin.livewire.admin-error-modal');
    }

    public function close()
    {
        if ($this->emitAfterClose) {
            $this->emit($this->emitAfterClose);
        }

        $this->closeModal();
    }

}