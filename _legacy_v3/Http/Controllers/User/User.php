<?php
namespace Modules\SaasPanel\Http\Controllers\User;

use Illuminate\Routing\Controller;
use Modules\SaasPanel\Models\Website;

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
