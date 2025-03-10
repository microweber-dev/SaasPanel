<?php

namespace MicroweberPackages\Modules\Panel\Http\Livewire\Auth;

use DanHarrin\LivewireRateLimiting\Exceptions\TooManyRequestsException;
use Illuminate\Http\Request;
use Livewire\Component;
use MicroweberPackages\User\Http\Controllers\UserForgotPasswordController;

class ForgotPassword extends Component {

    public $success = false;
    public $captcha;
    public $email;

    public $listeners = [
        'setCaptchaToken' => 'setCaptchaToken',
    ];

    public function setCaptchaToken($token)
    {
        $this->captcha = $token;
    }

    public function send()
    {


        $this->validate([
            'captcha'=> 'required',
            'email' => 'required|email',
        ]);

        $newForgotPasswordRequest = request();
        $newForgotPasswordRequest->headers->set('Accept', 'application/json');
        $newForgotPasswordRequest->setMethod('POST');
        $newForgotPasswordRequest->request->add([
            'email' => $this->email,
            'captcha' => $this->captcha,
        ]);

        $send = (new UserForgotPasswordController())->send($newForgotPasswordRequest);

        if (method_exists($send, 'getData')) {
            $sendResponse = $send->getData();
            if (isset($sendResponse->message)) {
                if (isset($sendResponse->error)) {
                    $this->addError('error', $sendResponse->message);
                }
                if (isset($sendResponse->success)) {
                    $this->addError('success', $sendResponse->message);
                    $this->success = $sendResponse->message;
                }
            }
        } else {
            $this->addError('error', 'Forgot password submit failed');
        }

    }

    public function render()
    {
        return view('panel::user.livewire.auth.forgot-password');
    }
}
