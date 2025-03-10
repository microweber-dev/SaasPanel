<?php

namespace MicroweberPackages\Modules\Panel\Http\Livewire\Admin;

use Livewire\Component;

class UserPreview extends Component
{

    public $userId = 0;

    public function mount($userId = 0)
    {
        $this->userId = $userId;
    }

    public function render()
    {
        $user = \MicroweberPackages\User\Models\User::find($this->userId);

        return view('panel::admin.livewire.user-preview', [
            'user' => $user
        ]);
    }
}
