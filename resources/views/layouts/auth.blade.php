@php
    use Modules\SaasPanel\Support\TemplateCatalog;

    $brand = app()->ui->brand_name();

    // Resolve a real brand logo image, mirroring the /create gallery logic so
    // the three branded surfaces (create / sign-in / sign-up) share one mark.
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
    <title>{{ $title ?? __('Welcome') }} · {{ $brand }}</title>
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
        }
        * { box-sizing: border-box; }
        html, body { margin: 0; padding: 0; min-height: 100%; }
        body {
            font-family: 'Inter', system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif;
            color: var(--mwc-ink);
            background: var(--mwc-bg);
            -webkit-font-smoothing: antialiased;
        }
        a { text-decoration: none; color: inherit; }

        /* ---- Split shell ---- */
        .mwc-auth { display: grid; grid-template-columns: 1.05fr 1fr; min-height: 100vh; }

        /* Brand hero (left) */
        .mwc-hero {
            position: relative; overflow: hidden; color: #fff;
            background: linear-gradient(150deg, var(--mwc-purple) 0%, #a7008f 48%, var(--mwc-pink) 115%);
            padding: 48px 56px; display: flex; flex-direction: column;
        }
        .mwc-hero::after {
            content: ""; position: absolute; right: -140px; bottom: -160px;
            width: 420px; height: 420px; border-radius: 50%;
            background: radial-gradient(circle at center, rgba(255,255,255,.18), transparent 70%);
        }
        .mwc-hero-logo { display: inline-flex; align-items: center; min-height: 44px; font-weight: 800; font-size: 20px; letter-spacing: -0.02em; }
        .mwc-hero-logo img { height: 30px; width: auto; max-width: 180px; display: block; filter: brightness(0) invert(1); }
        .mwc-hero-body { margin: auto 0; position: relative; z-index: 1; max-width: 460px; }
        .mwc-hero-eyebrow {
            display: inline-block; font-size: 13px; font-weight: 700; letter-spacing: .08em;
            text-transform: uppercase; color: rgba(255,255,255,.82); margin-bottom: 16px;
        }
        .mwc-hero-body h2 { font-size: clamp(30px, 3.4vw, 42px); line-height: 1.1; font-weight: 800; letter-spacing: -0.03em; margin: 0 0 18px; }
        .mwc-hero-body p { font-size: 17px; line-height: 1.55; color: rgba(255,255,255,.88); margin: 0 0 26px; }
        .mwc-hero-list { list-style: none; margin: 0; padding: 0; display: flex; flex-direction: column; gap: 14px; }
        .mwc-hero-list li { display: flex; align-items: flex-start; gap: 12px; font-size: 15.5px; font-weight: 500; color: rgba(255,255,255,.95); }
        .mwc-hero-list svg { flex: none; margin-top: 2px; }
        .mwc-hero-foot { position: relative; z-index: 1; font-size: 13.5px; color: rgba(255,255,255,.72); }

        /* Form side (right) */
        .mwc-pane { display: flex; flex-direction: column; padding: 40px 24px; }
        .mwc-pane-top { display: flex; align-items: center; justify-content: space-between; max-width: 440px; width: 100%; margin: 0 auto; }
        .mwc-brand-sm { display: none; align-items: center; min-height: 44px; font-weight: 800; font-size: 18px; letter-spacing: -0.02em; }
        .mwc-brand-sm span { color: var(--mwc-purple); }
        .mwc-brand-sm img { height: 28px; width: auto; max-width: 160px; display: block; }
        .mwc-pane-top .mwc-switch { font-size: 14px; color: var(--mwc-muted); font-weight: 500; }
        .mwc-pane-top .mwc-switch a { color: var(--mwc-purple); font-weight: 700; }
        .mwc-form-wrap { margin: auto 0; width: 100%; max-width: 440px; margin-left: auto; margin-right: auto; padding: 32px 0; }
        .mwc-form-head { margin-bottom: 26px; }
        .mwc-form-head h1 { font-size: 30px; font-weight: 800; letter-spacing: -0.03em; margin: 0 0 8px; }
        .mwc-form-head p { font-size: 15px; color: var(--mwc-muted); margin: 0; }

        /* Fields */
        .mwc-field { margin-bottom: 16px; }
        .mwc-row2 { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
        .mwc-label { display: block; font-size: 13.5px; font-weight: 600; margin-bottom: 7px; }
        .mwc-input {
            width: 100%; min-height: 48px; padding: 0 14px; font-size: 15px; font-family: inherit;
            color: var(--mwc-ink); background: #fff; border: 1px solid var(--mwc-field-line);
            border-radius: 12px; transition: border-color .15s ease, box-shadow .15s ease;
        }
        .mwc-input:focus { outline: none; border-color: var(--mwc-purple); box-shadow: 0 0 0 4px rgba(116,0,144,.12); }
        .mwc-input.mwc-invalid { border-color: var(--mwc-pink); }
        .mwc-error { display: block; color: var(--mwc-pink); font-size: 13px; font-weight: 500; margin-top: 6px; }
        .mwc-alert {
            background: #fff0f4; border: 1px solid #ffc9d8; color: #b4003a;
            border-radius: 12px; padding: 12px 14px; font-size: 14px; font-weight: 500; margin-bottom: 18px;
        }

        .mwc-rowbetween { display: flex; align-items: center; justify-content: space-between; margin-bottom: 20px; }
        .mwc-check { display: inline-flex; align-items: center; gap: 9px; font-size: 14px; color: var(--mwc-muted); cursor: pointer; min-height: 44px; }
        .mwc-check input { width: 18px; height: 18px; accent-color: var(--mwc-purple); }
        .mwc-forgot { font-size: 14px; font-weight: 600; color: var(--mwc-purple); min-height: 44px; display: inline-flex; align-items: center; }

        .mwc-btn {
            display: inline-flex; align-items: center; justify-content: center; gap: 8px; width: 100%;
            min-height: 50px; padding: 0 22px; border: 0; border-radius: 12px; cursor: pointer;
            font-family: inherit; font-weight: 700; font-size: 15.5px; color: #fff;
            background: var(--mwc-ink); transition: background .15s ease, transform .08s ease, opacity .15s ease;
        }
        .mwc-btn:hover { background: var(--mwc-purple); }
        .mwc-btn:active { transform: scale(.99); }
        .mwc-btn[disabled] { opacity: .6; cursor: default; }
        .mwc-btn .mwc-spin { display: none; }
        .mwc-btn[data-loading] .mwc-spin { display: inline-block; }

        /* Social / divider */
        .mwc-divider { display: flex; align-items: center; gap: 14px; margin: 24px 0; color: var(--mwc-muted); font-size: 13px; font-weight: 600; }
        .mwc-divider::before, .mwc-divider::after { content: ""; flex: 1; height: 1px; background: var(--mwc-line); }
        .mwc-social { display: grid; grid-template-columns: 1fr; gap: 10px; }
        .mwc-social.mwc-social-2 { grid-template-columns: 1fr 1fr; }
        .mwc-social a {
            display: inline-flex; align-items: center; justify-content: center; gap: 9px;
            min-height: 48px; padding: 0 16px; border: 1px solid var(--mwc-field-line); border-radius: 12px;
            font-weight: 600; font-size: 14.5px; color: var(--mwc-ink); background: #fff;
            transition: border-color .15s ease, background .15s ease;
        }
        .mwc-social a:hover { border-color: var(--mwc-purple); background: #faf5fc; }

        .mwc-foot { text-align: center; font-size: 13.5px; color: var(--mwc-muted); max-width: 440px; margin: 8px auto 0; }
        .mwc-foot a { color: var(--mwc-purple); font-weight: 600; }

        .mwc-captcha-box { display: flex; align-items: center; gap: 12px; }
        .mwc-captcha-box img { height: 48px; width: auto; border: 1px solid var(--mwc-field-line); border-radius: 10px; cursor: pointer; background: #fff; }
        .mwc-captcha-box .mwc-input { flex: 1; }

        /* Inline "Sign in" / "Create an account" switch link: 44px hit area. */
        .mwc-switch a { display: inline-block; padding: 14px 4px; margin: -14px 0; }
        .mwc-pane-top { gap: 12px; }
        .mwc-switch { text-align: right; }
        @media (max-width: 880px) {
            .mwc-auth { grid-template-columns: 1fr; }
            .mwc-hero { display: none; }
            .mwc-brand-sm { display: inline-flex; }
            .mwc-pane { padding: 28px 20px 40px; }
        }
    </style>
    @livewireStyles
    @stack('styles')
</head>
<body>
    @php
        $isRegister = request()->is('sign-up');
    @endphp
    <div class="mwc-auth">
        <aside class="mwc-hero">
            <a class="mwc-hero-logo" href="/" aria-label="{{ $brand }}">
                @if ($brandLogo)
                    <img src="{{ $brandLogo }}" alt="{{ $brand }}">
                @else
                    {{ $brand }}
                @endif
            </a>
            <div class="mwc-hero-body">
                <span class="mwc-hero-eyebrow">{{ __('Drag & drop website builder') }}</span>
                <h2>{{ __('Build a website your visitors will love.') }}</h2>
                <p>{{ __('Pick a template, drop in your content, and go live in minutes — no code, no limits.') }}</p>
                <ul class="mwc-hero-list">
                    @foreach ([
                        __('Beautiful, ready-made templates'),
                        __('Live drag & drop editing'),
                        __('Online shop, blog & pages built in'),
                    ] as $benefit)
                        <li>
                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none"><circle cx="10" cy="10" r="10" fill="rgba(255,255,255,.22)"/><path d="M6 10.2l2.6 2.6L14 7.4" stroke="#fff" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            <span>{{ $benefit }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
            <div class="mwc-hero-foot">&copy; {{ date('Y') }} {{ $brand }}. {{ __('All rights reserved.') }}</div>
        </aside>

        <main class="mwc-pane">
            <div class="mwc-pane-top">
                <a class="mwc-brand-sm" href="/" aria-label="{{ $brand }}">
                    @if ($brandLogo)
                        <img src="{{ $brandLogo }}" alt="{{ $brand }}">
                    @else
                        {{ $brand }}
                    @endif
                </a>
                @if ($isRegister)
                    <span class="mwc-switch">{{ __('Already have an account?') }} <a href="/sign-in">{{ __('Sign in') }}</a></span>
                @else
                    <span class="mwc-switch">{{ __('New here?') }} <a href="/sign-up">{{ __('Create an account') }}</a></span>
                @endif
            </div>

            {{ $slot }}
        </main>
    </div>
    @livewireScripts
    @stack('scripts')
</body>
</html>
