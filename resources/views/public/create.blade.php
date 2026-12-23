@php
    use Modules\SaasPanel\Support\TemplateCatalog;
    $brand = app()->ui->brand_name();

    // Resolve a real brand logo image, in priority order:
    //  (a) the site's configured admin logo, if it points at an image;
    //  (b) otherwise the first shipped Microweber logo asset that exists on disk.
    // Falls back to the text wordmark when nothing resolves.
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
    <title>{{ __('Choose a template') }} · {{ $brand }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --mwc-purple: #740090;
            --mwc-pink: #fd004c;
            --mwc-ink: #141019;
            --mwc-muted: #6b6775;
            --mwc-line: #ece9f1;
            --mwc-bg: #faf8fc;
        }
        * { box-sizing: border-box; }
        html, body { margin: 0; padding: 0; }
        body {
            font-family: 'Inter', system-ui, -apple-system, Segoe UI, Roboto, sans-serif;
            color: var(--mwc-ink);
            background: var(--mwc-bg);
            -webkit-font-smoothing: antialiased;
        }
        a { text-decoration: none; color: inherit; }
        .mwc-topbar {
            display: flex; align-items: center; justify-content: space-between;
            padding: 18px 24px; max-width: 1180px; margin: 0 auto;
        }
        .mwc-logo { font-weight: 800; font-size: 20px; letter-spacing: -0.02em; display: inline-flex; align-items: center; min-height: 44px; }
        .mwc-logo span { color: var(--mwc-purple); }
        .mwc-logo img { height: 30px; width: auto; max-width: 180px; display: block; }
        .mwc-back {
            font-weight: 600; font-size: 14px; color: var(--mwc-muted);
            min-height: 44px; display: inline-flex; align-items: center; padding: 0 8px;
        }
        .mwc-back:hover { color: var(--mwc-ink); }
        .mwc-hero { max-width: 760px; margin: 24px auto 8px; padding: 0 24px; text-align: center; }
        .mwc-eyebrow {
            display: inline-block; font-size: 13px; font-weight: 700; letter-spacing: .08em;
            text-transform: uppercase; color: var(--mwc-pink); margin-bottom: 14px;
        }
        .mwc-hero h1 {
            font-size: clamp(30px, 5vw, 46px); line-height: 1.08; font-weight: 800;
            letter-spacing: -0.03em; margin: 0 0 14px;
        }
        .mwc-hero p { font-size: 18px; line-height: 1.5; color: var(--mwc-muted); margin: 0; }
        .mwc-grid {
            max-width: 1180px; margin: 40px auto 64px; padding: 0 24px;
            display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 28px;
        }
        .mwc-card {
            background: #fff; border: 1px solid var(--mwc-line); border-radius: 18px;
            overflow: hidden; display: flex; flex-direction: column;
            transition: transform .18s ease, box-shadow .18s ease, border-color .18s ease;
        }
        .mwc-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 18px 40px -18px rgba(116, 0, 144, .35);
            border-color: #ddd4e6;
        }
        .mwc-thumb { aspect-ratio: 16 / 10; width: 100%; overflow: hidden; position: relative; background: #f1eef6; }
        .mwc-thumb img { width: 100%; height: 100%; object-fit: cover; object-position: top center; display: block; }
        .mwc-thumb-blank {
            width: 100%; height: 100%; display: flex; align-items: center; justify-content: center;
            font-size: 54px; font-weight: 300; color: #fff;
            background: linear-gradient(135deg, var(--mwc-purple), var(--mwc-pink));
        }
        .mwc-body { padding: 22px 22px 24px; display: flex; flex-direction: column; flex: 1; }
        .mwc-tag {
            font-size: 12px; font-weight: 700; letter-spacing: .06em; text-transform: uppercase;
            margin-bottom: 8px;
        }
        .mwc-card h3 { margin: 0 0 8px; font-size: 22px; font-weight: 800; letter-spacing: -0.02em; }
        .mwc-card p { margin: 0 0 20px; font-size: 15px; line-height: 1.55; color: var(--mwc-muted); flex: 1; }
        .mwc-btn {
            display: inline-flex; align-items: center; justify-content: center; gap: 8px;
            min-height: 48px; padding: 0 22px; border-radius: 12px; font-weight: 700; font-size: 15px;
            color: #fff; background: var(--mwc-ink); transition: background .15s ease, transform .1s ease;
        }
        .mwc-btn:hover { background: var(--mwc-purple); }
        .mwc-btn:active { transform: scale(.98); }
        .mwc-foot { text-align: center; color: var(--mwc-muted); font-size: 14px; padding: 0 24px 48px; }
        .mwc-foot a { color: var(--mwc-purple); font-weight: 600; }
        @media (max-width: 560px) {
            .mwc-grid { grid-template-columns: 1fr; gap: 20px; margin-top: 28px; }
        }
    </style>
</head>
<body>
    <header class="mwc-topbar">
        <a class="mwc-logo" href="/" aria-label="{{ $brand }}">
            @if ($brandLogo)
                <img src="{{ $brandLogo }}" alt="{{ $brand }}">
            @else
                micro<span>weber</span>
            @endif
        </a>
        <a class="mwc-back" href="/">&larr; {{ __('Back to site') }}</a>
    </header>

    <section class="mwc-hero">
        <span class="mwc-eyebrow">{{ __('Start in minutes') }}</span>
        <h1>{{ __('Choose a template to start') }}</h1>
        <p>{{ __('Pick a starting point — you can change everything later with drag & drop.') }}</p>
    </section>

    <main class="mwc-grid">
        @foreach ($templates as $key => $meta)
            @php $preview = TemplateCatalog::previewUrl($key); @endphp
            <article class="mwc-card">
                <div class="mwc-thumb">
                    @if ($preview)
                        <img src="{{ $preview }}" alt="{{ $meta['label'] }} {{ __('template preview') }}" loading="lazy">
                    @else
                        <div class="mwc-thumb-blank">+</div>
                    @endif
                </div>
                <div class="mwc-body">
                    <div class="mwc-tag" style="color: {{ $meta['accent'] }}">{{ $meta['tagline'] }}</div>
                    <h3>{{ $meta['label'] }}</h3>
                    <p>{{ $meta['description'] }}</p>
                    <a class="mwc-btn" href="{{ route('saas.create.start', ['template' => $key]) }}">
                        {{ __('Use this template') }}
                    </a>
                </div>
            </article>
        @endforeach
    </main>

    <footer class="mwc-foot">
        {{ __('Already have an account?') }} <a href="/profile/login">{{ __('Sign in') }}</a>
    </footer>
</body>
</html>
