<div class="mwc-form-wrap">
    @include('saaspanel::partials.picked-template', ['next' => __('Sign in and we will set up your website next.')])
    <div class="mwc-form-head">
        <h1>{{ __('Welcome back') }}</h1>
        <p>{{ __('Sign in to manage your websites.') }}</p>
    </div>

    @if (session('mwc_notice'))
        <div class="mwc-alert" style="background:#f3edfa;border-color:#e0cff0;color:#5a0070;">{{ session('mwc_notice') }}</div>
    @endif

    <form wire:submit="authenticate" novalidate>
        <div class="mwc-field">
            <label class="mwc-label" for="mwc-email">{{ __('Email') }}</label>
            <input type="email" id="mwc-email" class="mwc-input @error('email') mwc-invalid @enderror"
                   wire:model="email" autocomplete="email" autofocus placeholder="you@example.com">
            @error('email') <span class="mwc-error">{{ $message }}</span> @enderror
        </div>

        <div class="mwc-field">
            <label class="mwc-label" for="mwc-password">{{ __('Password') }}</label>
            <input type="password" id="mwc-password" class="mwc-input @error('password') mwc-invalid @enderror"
                   wire:model="password" autocomplete="current-password" placeholder="••••••••">
            @error('password') <span class="mwc-error">{{ $message }}</span> @enderror
        </div>

        <div class="mwc-rowbetween">
            <label class="mwc-check">
                <input type="checkbox" wire:model="remember"> {{ __('Remember me') }}
            </label>
            <a class="mwc-forgot" href="/profile/password-reset/request">{{ __('Forgot password?') }}</a>
        </div>

        <button type="submit" class="mwc-btn" wire:loading.attr="disabled" wire:target="authenticate">
            <span wire:loading.remove wire:target="authenticate">{{ __('Sign in') }}</span>
            <span wire:loading wire:target="authenticate">{{ __('Signing in…') }}</span>
        </button>
    </form>

    @include('saaspanel::partials.social')

    <p class="mwc-foot" style="margin-top:26px;">
        {{ __("Don't have an account?") }} <a href="/sign-up">{{ __('Create one') }}</a>
    </p>
</div>
