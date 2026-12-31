<div class="mwc-form-wrap">
    <style>
        .mwc-btn.mwc-btn-blue { background: #0d6efd; }
        .mwc-btn.mwc-btn-blue:hover { background: #0b5ed7; }
    </style>
    @include('saaspanel::partials.picked-template')
    <div class="mwc-form-head">
        <h1>{{ __('Create your account') }}</h1>
        <p>{{ __('Start building your website — it only takes a minute.') }}</p>
    </div>

    <form wire:submit="register" novalidate>
        <div class="mwc-row2">
            <div class="mwc-field">
                <label class="mwc-label" for="mwc-first">{{ __('First name') }}</label>
                <input type="text" id="mwc-first" class="mwc-input @error('first_name') mwc-invalid @enderror"
                       wire:model="first_name" autocomplete="given-name" autofocus>
                @error('first_name') <span class="mwc-error">{{ $message }}</span> @enderror
            </div>
            <div class="mwc-field">
                <label class="mwc-label" for="mwc-last">{{ __('Last name') }}</label>
                <input type="text" id="mwc-last" class="mwc-input @error('last_name') mwc-invalid @enderror"
                       wire:model="last_name" autocomplete="family-name">
                @error('last_name') <span class="mwc-error">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="mwc-field">
            <label class="mwc-label" for="mwc-email">{{ __('Email') }}</label>
            <input type="email" id="mwc-email" class="mwc-input @error('email') mwc-invalid @enderror"
                   wire:model="email" autocomplete="email" placeholder="you@example.com">
            @error('email') <span class="mwc-error">{{ $message }}</span> @enderror
        </div>

        <div class="mwc-row2">
            <div class="mwc-field">
                <label class="mwc-label" for="mwc-password">{{ __('Password') }}</label>
                <input type="password" id="mwc-password" class="mwc-input @error('password') mwc-invalid @enderror"
                       wire:model="password" autocomplete="new-password" placeholder="••••••••">
                @error('password') <span class="mwc-error">{{ $message }}</span> @enderror
            </div>
            <div class="mwc-field">
                <label class="mwc-label" for="mwc-password2">{{ __('Confirm password') }}</label>
                <input type="password" id="mwc-password2" class="mwc-input @error('passwordConfirmation') mwc-invalid @enderror"
                       wire:model="passwordConfirmation" autocomplete="new-password" placeholder="••••••••">
                @error('passwordConfirmation') <span class="mwc-error">{{ $message }}</span> @enderror
            </div>
        </div>

        {{-- Captcha: rendered from the existing Microweber captcha image endpoint
             (api/captcha stores the answer in the session). Wrapped in wire:ignore
             so Livewire re-renders (e.g. a validation error) don't swap the image
             out from under the user. The entered value is pushed to the component
             via Alpine ($wire.set), the same bridge the profile captcha field uses. --}}
        <div class="mwc-field">
            <label class="mwc-label" for="mwc-captcha">{{ __('Security code') }}</label>
            <div class="mwc-captcha-box" wire:ignore x-data="{}">
                <img src="{{ api_link('captcha') }}?w=130&h=48&rand={{ time() }}"
                     alt="{{ __('Security code') }}"
                     title="{{ __('Click to refresh') }}"
                     x-on:click="$el.src='{{ api_link('captcha') }}?w=130&h=48&rand='+Date.now()">
                <input type="text" id="mwc-captcha" class="mwc-input"
                       x-on:input="$wire.set('captcha', $event.target.value, false)"
                       autocomplete="off" inputmode="numeric" placeholder="{{ __('Enter the code above') }}">
            </div>
            @error('captcha') <span class="mwc-error">{{ $message }}</span> @enderror
        </div>

        {{-- Brand blue: the page's one submit action. --}}
        <button type="submit" class="mwc-btn mwc-btn-blue" style="margin-top:6px;" wire:loading.attr="disabled" wire:target="register">
            <span wire:loading.remove wire:target="register">{{ __('Create account') }}</span>
            <span wire:loading wire:target="register">{{ __('Creating account…') }}</span>
        </button>
    </form>

    @include('saaspanel::partials.social')

    <p class="mwc-foot" style="margin-top:26px;">
        {{ __('By creating an account you agree to our terms of service.') }}
    </p>
</div>
