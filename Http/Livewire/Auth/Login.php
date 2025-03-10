<?php
namespace MicroweberPackages\Modules\Panel\Http\Livewire\Auth;

use Livewire\Component;
use MicroweberPackages\App\Http\RequestRoute;
use MicroweberPackages\User\Http\Controllers\UserLoginController;
use MicroweberPackages\User\Http\Requests\LoginRequest;

class Login extends Component {

    public $captcha;
    public $email;
    public $password;

    public $listeners = [
        'setCaptchaToken' => 'setCaptchaToken',
    ];

    public function setCaptchaToken($token)
    {
        $this->captcha = $token;
    }

    public function login()
    {
        $this->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $newLoginRequest = new LoginRequest();
        $newLoginRequest->headers->set('Accept', 'application/json');
        $newLoginRequest->setMethod('POST');
        $newLoginRequest->setLaravelSession(request()->session());
        $newLoginRequest->request->add([
            'email' => $this->email,
            'password' => $this->password,
            'captcha' => $this->captcha,
        ]);

        $login = (new UserLoginController())->login($newLoginRequest);

        if (user_id()) {
            $redirectUrl = site_url('projects');
            return redirect($redirectUrl);
        }

        $this->addError('error', 'Wrong email or password.');

    }

    public function render()
    {
        return view('panel::user.livewire.auth.login');
    }
}
