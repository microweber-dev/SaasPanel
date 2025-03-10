<?php

namespace MicroweberPackages\Modules\Panel\Http\Livewire\Admin;

use LivewireUI\Modal\ModalComponent;

class AdminSuccessModal extends ModalComponent
{
    public $emitAfterClose = false;
    public $title = 'Success!';
    public $message = 'Action completed successfully!';

    public function render()
    {
        return view('panel::admin.livewire.admin-success-modal');
    }

    public function close()
    {
        if ($this->emitAfterClose) {
            $this->emit($this->emitAfterClose);
        }

        $this->closeModal();
    }
}