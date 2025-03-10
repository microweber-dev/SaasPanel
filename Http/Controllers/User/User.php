<?php
namespace MicroweberPackages\Modules\Panel\Http\Controllers\User;

use Illuminate\Routing\Controller;
use MicroweberPackages\Modules\Panel\Models\Website;

class User extends Controller
{
    public function profile()
    {
        return view('panel::user.render-livewire', [
            'component' => 'panel::user-profile'
        ]);
    }

    public function affiliate()
    {
        return view('panel::user.render-livewire', [
            'component' => 'panel::user-affiliate'
        ]);
    }

    public function changePassword()
    {
        return view('panel::user.render-livewire', [
            'component' => 'panel::user-change-password'
        ]);
    }

}
