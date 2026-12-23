@php
    /*
     * Branded social-login block, scoped to this SaaS site. Mirrors the provider
     * set the profile panel's filament-socialite plugin exposes
     * (MicroweberFilamentSocialitePlugin::configure()), but renders our own
     * markup so it works on a plain public web route (no Filament panel context).
     *
     * Each provider is gated on SocialLogin::isProviderEnabled() — which reads the
     * env-driven OAuth config — so nothing renders until keys are added, exactly
     * like the profile panel. When enabled, each links to the existing redirect
     * route /profile/oauth/<provider> (route socialite.filament.profile.oauth.redirect),
     * reusing the real OAuth backend.
     */
    use MicroweberPackages\SocialLogin\Facades\SocialLogin;

    $providerMeta = [
        'google'    => ['label' => __('Google')],
        'facebook'  => ['label' => __('Facebook')],
        'github'    => ['label' => __('GitHub')],
        'twitter'   => ['label' => __('Twitter')],
        'linkedin'  => ['label' => __('LinkedIn')],
        'microweber'=> ['label' => __('Microweber')],
    ];

    $enabledProviders = [];
    foreach ($providerMeta as $key => $meta) {
        try {
            if (SocialLogin::isProviderEnabled($key)) {
                $enabledProviders[$key] = $meta;
            }
        } catch (\Throwable $e) {
            // Provider not configured — skip silently.
        }
    }
@endphp

@if (! empty($enabledProviders))
    <div class="mwc-divider">{{ __('or continue with') }}</div>
    <div class="mwc-social {{ count($enabledProviders) > 1 ? 'mwc-social-2' : '' }}">
        @foreach ($enabledProviders as $key => $meta)
            <a href="/profile/oauth/{{ $key }}" rel="nofollow">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="12" cy="12" r="11" fill="#ece9f1"/><path d="M8 12h8M12 8v8" stroke="#740090" stroke-width="1.6" stroke-linecap="round"/></svg>
                {{ $meta['label'] }}
            </a>
        @endforeach
    </div>
@endif
