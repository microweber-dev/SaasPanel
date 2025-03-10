<?php

namespace MicroweberPackages\Modules\Panel\Http\Livewire\Auth;

use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use MicroweberPackages\User\Http\Controllers\UserRegisterController;
use MicroweberPackages\User\Http\Requests\RegisterRequest;
use MicroweberPackages\Option\Facades\Option;

class Register extends Component {

    public $firstName;
    public $lastName;
    public $email;
    public $password;
    public $repeatPassword;

    public function register()
    {
        $this->validate([
            'firstName' => 'required',
            'lastName' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
            'repeatPassword' => 'required|same:password',
        ]);

        $newRegisterRequest = (new RegisterRequest());
        $newRegisterRequest->setMethod('POST');
        $newRegisterRequest->setLaravelSession(request()->session());
        $newRegisterRequest->request->add([
            'first_name' => $this->firstName,
            'last_name' => $this->lastName,
            'email' => $this->email,
            'password' => $this->password,
            'username'=>time().rand(1111,9999),
        ]);

        $register = (new UserRegisterController())->register($newRegisterRequest);

        if (method_exists($register, 'getData')) {
            $registerResponse = $register->getData();
            if (isset($registerResponse->error)) {
                $this->addError('error', $registerResponse->error);
                return;
            }

            $registrationApprovalRequired = Option::getValue('registration_approval_required', 'users');
            if ($registrationApprovalRequired) {
                $this->addError('success', 'Register success. <br /> Please wait for approval.');
                return;
            }

            $isVerfiedEmailRequired = Option::getValue('register_email_verify', 'users');
            if ($isVerfiedEmailRequired) {
                $this->addError('success', 'Register success. <br /> Please verify your email.');
                return;
            }

            if (user_id()) {
                $this->addError('success', 'Register success');
                $redirectUrl = site_url('projects');
                return redirect($redirectUrl);
            }
        }

        $this->addError('error', 'Register failed');
        return;
    }

    public function render()
    {
        return view('panel::user.livewire.auth.register');
    }
}
