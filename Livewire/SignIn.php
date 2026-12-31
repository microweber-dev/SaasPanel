<?php

namespace Modules\SaasPanel\Livewire;

use Illuminate\Validation\ValidationException;
use Livewire\Component;

/**
 * Custom-branded sign-in page for the SaaS site (route /sign-in).
 *
 * This is a thin, presentational wrapper over Microweber's existing auth
 * backend: it collects email + password and delegates to
 * app()->user_manager->login(), exactly the way the stock profile-panel
 * Login page does — no new authentication logic.
 */
class SignIn extends Component
{
    public string $email = '';
    public string $password = '';
    public bool $remember = true;

    protected function rules(): array
    {
        return [
            'email' => ['required', 'email'],
            'password' => ['required'],
        ];
    }

    public function authenticate()
    {
        $this->validate();

        // Reuse the Microweber auth backend (same call the profile Login page makes).
        $response = app()->user_manager->login([
            'email' => $this->email,
            'password' => $this->password,
            'remember' => $this->remember ? 1 : 0,
        ]);

        if (is_array($response) && isset($response['errors']) && ! empty($response['errors'])) {
            $messages = $response['errors'];
            $flat = [];
            foreach ($messages as $key => $value) {
                $field = in_array($key, ['email', 'password']) ? $key : 'email';
                $flat[$field] = is_array($value) ? implode(' ', $value) : $value;
            }
            throw ValidationException::withMessages($flat);
        }

        if (is_array($response) && isset($response['error']) && is_string($response['error'])) {
            throw ValidationException::withMessages([
                'email' => $response['error'],
            ]);
        }

        if (auth()->check()) {
            // Honour a remembered destination (e.g. the branded create page a
            // guest was sent here from); otherwise the branded projects dashboard.
            return $this->redirect(session()->pull('url.intended', '/projects'), navigate: false);
        }

        throw ValidationException::withMessages([
            'email' => __('Invalid email or password.'),
        ]);
    }

    public function render()
    {
        return view('saaspanel::livewire.sign-in')
            ->layout('saaspanel::layouts.auth', ['title' => __('Sign in')]);
    }
}
