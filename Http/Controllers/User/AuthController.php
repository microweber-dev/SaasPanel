<?php
namespace MicroweberPackages\Modules\Panel\Http\Controllers\User;

use Illuminate\Routing\Controller;
use MicroweberPackages\App\Http\RequestRoute;
use MicroweberPackages\Modules\Panel\Models\Website;

class AuthController extends Controller
{
    public function login()
    {
        return view('panel::user.livewire.auth.render', [
            'component' => 'panel::auth-login'
        ]);
    }

    public function register()
    {
        return view('panel::user.livewire.auth.render', [
            'component' => 'panel::auth-register'
        ]);
    }

    public function forgotPassword()
    {
        return view('panel::user.livewire.auth.render', [
            'component' => 'panel::auth-forgot-password'
        ]);
    }

}
