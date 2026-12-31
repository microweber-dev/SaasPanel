@php
    use Modules\SaasPanel\Support\TemplateCatalog;

    $brand = app()->ui->brand_name();
    $user = auth()->user();
    $userEmail = $user?->email ?? '';
    $userName = trim(($user->first_name ?? '') . ' ' . ($user->last_name ?? '')) ?: ($userEmail ?: __('Account'));
    $initial = strtoupper(mb_substr($userName !== '' ? $userName : 'U', 0, 1));

    // Resolve a real brand logo image, mirroring the auth layout so every
    // branded surface (create / sign-in / sign-up / projects) shares one mark.
    $brandLogo = null;
    $adminLogo = (string) (app()->ui->admin_logo() ?? '');
    if ($adminLogo !== '' && preg_match('/\.(svg|png|jpe?g|webp|gif)(\?|$)/i', $adminLogo)) {
        $brandLogo = $adminLogo;
    } else {
        foreach ([
            '/vendor/microweber-packages/frontend-assets-libs/img/logo.svg',
            '/vendor/microweber-packages/frontend-assets-libs/img/microweber-cms-logo-login.svg',
        ] as $candidate) {
            if (is_file(public_path(ltrim($candidate, '/')))) {
                $brandLogo = $candidate;
                break;
            }
        }
    }
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="ltr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? __('My websites') }} · {{ $brand }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --mwc-purple: #740090;
            --mwc-pink: #fd004c;
            --mwc-ink: #141019;
            --mwc-muted: #6b6775;
            --mwc-line: #ece9f1;
            --mwc-bg: #faf8fc;
            --mwc-field-line: #ddd4e6;
            --mwc-card-shadow: 0 1px 2px rgba(20,16,25,.04), 0 10px 30px -18px rgba(20,16,25,.18);
        }
        * { box-sizing: border-box; }
        html, body { margin: 0; padding: 0; min-height: 100%; }
        body {
            font-family: 'Inter', system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif;
            color: var(--mwc-ink); background: var(--mwc-bg);
            -webkit-font-smoothing: antialiased;
        }
        a { text-decoration: none; color: inherit; }

        /* ---- Top bar ---- */
        .mwc-topbar {
            position: sticky; top: 0; z-index: 30; background: rgba(255,255,255,.92);
            backdrop-filter: saturate(140%) blur(8px); border-bottom: 1px solid var(--mwc-line);
        }
        .mwc-topbar-in {
            max-width: 1120px; margin: 0 auto; padding: 0 24px;
            height: 64px; display: flex; align-items: center; justify-content: space-between; gap: 16px;
        }
        .mwc-logo { display: inline-flex; align-items: center; min-height: 44px; font-weight: 800; font-size: 19px; letter-spacing: -0.02em; color: var(--mwc-ink); }
        .mwc-logo img { height: 28px; width: auto; max-width: 170px; display: block; }
        .mwc-top-right { display: flex; align-items: center; gap: 14px; }

        .mwc-btn {
            display: inline-flex; align-items: center; justify-content: center; gap: 8px;
            min-height: 44px; padding: 0 18px; border: 0; border-radius: 11px; cursor: pointer;
            font-family: inherit; font-weight: 700; font-size: 14.5px; color: #fff;
            background: var(--mwc-ink); transition: background .15s ease, transform .08s ease, opacity .15s ease;
        }
        .mwc-btn:hover { background: var(--mwc-purple); }
        .mwc-btn:active { transform: scale(.99); }
        .mwc-btn svg { flex: none; }

        .mwc-user { position: relative; }
        .mwc-user-btn {
            display: inline-flex; align-items: center; gap: 9px; min-height: 44px; padding: 5px 9px 5px 5px;
            border: 1px solid var(--mwc-field-line); border-radius: 999px; background: #fff; cursor: pointer;
            font-family: inherit; font-size: 14px; font-weight: 600; color: var(--mwc-ink);
        }
        .mwc-user-btn:hover { border-color: var(--mwc-purple); }
        .mwc-avatar {
            width: 32px; height: 32px; border-radius: 50%; flex: none; display: inline-flex;
            align-items: center; justify-content: center; font-weight: 800; font-size: 14px; color: #fff;
            background: linear-gradient(135deg, var(--mwc-purple), var(--mwc-pink));
        }
        .mwc-user-name { max-width: 160px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .mwc-user-caret { color: var(--mwc-muted); }
        .mwc-menu {
            position: absolute; right: 0; top: calc(100% + 8px); min-width: 220px; background: #fff;
            border: 1px solid var(--mwc-line); border-radius: 14px; box-shadow: var(--mwc-card-shadow);
            padding: 8px; display: none;
        }
        .mwc-menu[data-open] { display: block; }
        .mwc-menu-email { padding: 8px 12px 10px; font-size: 13px; color: var(--mwc-muted); border-bottom: 1px solid var(--mwc-line); margin-bottom: 6px; overflow: hidden; text-overflow: ellipsis; }
        .mwc-menu a, .mwc-menu button {
            display: flex; align-items: center; gap: 10px; width: 100%; text-align: left;
            padding: 9px 12px; border: 0; background: none; border-radius: 9px; cursor: pointer;
            font-family: inherit; font-size: 14px; font-weight: 600; color: var(--mwc-ink);
        }
        .mwc-menu a:hover, .mwc-menu button:hover { background: var(--mwc-bg); color: var(--mwc-purple); }
        .mwc-menu form { margin: 0; }

        /* ---- Page shell ---- */
        .mwc-wrap { max-width: 1120px; margin: 0 auto; padding: 36px 24px 72px; }

        @media (max-width: 640px) {
            .mwc-topbar-in { padding: 0 16px; }
            .mwc-user-name { display: none; }
            .mwc-btn-label { display: none; }
            .mwc-btn { padding: 0 14px; }
            .mwc-wrap { padding: 24px 16px 56px; }
        }
    </style>
    @include('saaspanel::partials.flow-styles')
    <style>
        .mwc-topbar .mwc-cta { min-height: 44px; padding: 0 18px; font-size: 14.5px; border-radius: 11px; box-shadow: none; }
        .mwc-menu a, .mwc-menu button { min-height: 44px; }
        @media (max-width: 640px) { .mwc-topbar .mwc-cta { padding: 0 13px; } }
    </style>
    @livewireStyles
    @stack('styles')
</head>
<body>
    <header class="mwc-topbar">
        <div class="mwc-topbar-in">
            <a class="mwc-logo" href="/" aria-label="{{ $brand }}">
                @if ($brandLogo)
                    <img src="{{ $brandLogo }}" alt="{{ $brand }}">
                @else
                    {{ $brand }}
                @endif
            </a>
            <div class="mwc-top-right">
                {{-- Hidden on the create / building steps themselves, where it would
                     compete with (or lead away from) the step's own primary action. --}}
                @unless ($hideCreateCta ?? false)
                    <a class="mwc-cta mwc-cta-primary" href="{{ route('saas.create.gallery') }}" aria-label="{{ __('Create a website') }}">
                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M8 3.3v9.4M3.3 8h9.4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
                        <span class="mwc-btn-label">{{ __('Create a website') }}</span>
                    </a>
                @else
                    <a class="mwc-cta mwc-cta-ghost" href="{{ route('saas.projects') }}">{{ __('My websites') }}</a>
                @endunless
                <div class="mwc-user" x-data="{ open: false }" @keydown.escape.window="open = false" @click.outside="open = false">
                    <button type="button" class="mwc-user-btn" @click="open = !open" :aria-expanded="open.toString()" aria-haspopup="true">
                        <span class="mwc-avatar">{{ $initial }}</span>
                        <span class="mwc-user-name">{{ $userName }}</span>
                        <svg class="mwc-user-caret" width="14" height="14" viewBox="0 0 16 16" fill="none"><path d="M4 6l4 4 4-4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </button>
                    <div class="mwc-menu" :data-open="open ? '1' : null">
                        <div class="mwc-menu-email" title="{{ $userEmail }}">{{ $userEmail }}</div>
                        <a href="/projects">
                            <svg width="16" height="16" viewBox="0 0 16 16" fill="none"><rect x="2.3" y="2.3" width="4.6" height="4.6" rx="1" stroke="currentColor" stroke-width="1.4"/><rect x="9.1" y="2.3" width="4.6" height="4.6" rx="1" stroke="currentColor" stroke-width="1.4"/><rect x="2.3" y="9.1" width="4.6" height="4.6" rx="1" stroke="currentColor" stroke-width="1.4"/><rect x="9.1" y="9.1" width="4.6" height="4.6" rx="1" stroke="currentColor" stroke-width="1.4"/></svg>
                            {{ __('My websites') }}
                        </a>
                        <a href="/profile/edit-profile">
                            <svg width="16" height="16" viewBox="0 0 16 16" fill="none"><circle cx="8" cy="5.4" r="2.6" stroke="currentColor" stroke-width="1.4"/><path d="M3 13c.6-2.3 2.6-3.6 5-3.6S12.4 10.7 13 13" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/></svg>
                            {{ __('Account settings') }}
                        </a>
                        <form method="POST" action="{{ route('filament.profile.auth.logout') }}">
                            @csrf
                            <button type="submit">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M6 2.5H3.5A1.5 1.5 0 002 4v8a1.5 1.5 0 001.5 1.5H6M10.5 11l3-3-3-3M13 8H6.2" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                {{ __('Sign out') }}
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <main class="mwc-wrap">
        {{ $slot }}
    </main>

    @livewireScripts
    @stack('scripts')
</body>
</html>
