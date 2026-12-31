<?php

namespace Modules\SaasPanel\Livewire;

use Illuminate\Validation\ValidationException;
use Livewire\Component;
use MicroweberPackages\User\Services\UserManager;

/**
 * Custom-branded sign-up page for the SaaS site (route /sign-up).
 *
 * Presentational wrapper over Microweber's existing registration backend: it
 * collects the standard fields + captcha and delegates to
 * UserManager::register(), mirroring the stock profile-panel Register page.
 * On success the backend logs the user in, so we send them straight into the
 * template picker at /create.
 */
class SignUp extends Component
{
    public string $first_name = '';
    public string $last_name = '';
    public string $email = '';
    public string $password = '';
    public string $passwordConfirmation = '';
    public ?string $captcha = null;

    protected function rules(): array
    {
        return [
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'password' => ['required', 'min:1'],
            'passwordConfirmation' => ['required', 'same:password'],
        ];
    }

    public function register()
    {
        // Client-side shape validation first (captcha + uniqueness are validated
        // by the backend UserManager::register()).
        $this->validate();

        $userManager = app(UserManager::class);

        $response = $userManager->register([
            'first_name' => $this->first_name,
            'last_name' => $this->last_name,
            'email' => $this->email,
            'password' => $this->password,
            'password_confirmation' => $this->passwordConfirmation,
            'captcha' => $this->captcha,
        ]);

        if (is_array($response) && isset($response['errors']) && ! empty($response['errors'])) {
            $flat = [];
            foreach ($response['errors'] as $key => $value) {
                $value = is_array($value) ? implode(' ', $value) : $value;
                // Map backend field keys onto our public property names.
                $field = match ($key) {
                    'captcha' => 'captcha',
                    'password' => 'password',
                    'confirm_password' => 'passwordConfirmation',
                    'first_name' => 'first_name',
                    'last_name' => 'last_name',
                    default => 'email',
                };
                $flat[$field] = $value;
            }
            throw ValidationException::withMessages($flat);
        }

        if (is_array($response) && isset($response['error']) && is_string($response['error'])) {
            throw ValidationException::withMessages([
                'email' => $response['error'],
            ]);
        }

        // The register flow logs the user in when no approval/verification is
        // required. Confirm an authenticated session, then head to the picker.
        if (auth()->check()) {
            // Honour a remembered destination (e.g. the branded create page a
            // guest picked a template on); otherwise the template gallery.
            return $this->redirect(session()->pull('url.intended', '/create'), navigate: false);
        }

        // No session (e.g. email verification / admin approval required): still a
        // successful registration — bounce to sign-in with a friendly note.
        if (is_array($response) && isset($response['success']) && $response['success']) {
            session()->flash('mwc_notice', is_string($response['success']) ? $response['success'] : __('Registration complete. Please sign in.'));
            return $this->redirect('/sign-in', navigate: false);
        }

        throw ValidationException::withMessages([
            'email' => __('Registration failed. Please try again.'),
        ]);
    }

    public function render()
    {
        return view('saaspanel::livewire.sign-up')
            ->layout('saaspanel::layouts.auth', ['title' => __('Create your account')]);
    }
}
