@php
    use Modules\SaasPanel\Support\TemplateCatalog;
    $brand = app()->ui->brand_name();
    $categories = TemplateCatalog::categories();
    $isAuthed = auth()->check();
    $hasBlank = isset($templates['Base']);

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
        html, body { margin: 0; padding: 0; }
        body {
            font-family: 'Inter', system-ui, -apple-system, Segoe UI, Roboto, sans-serif;
            color: var(--mwc-ink);
            background: var(--mwc-bg);
            -webkit-font-smoothing: antialiased;
        }
        a { text-decoration: none; color: inherit; }
        [hidden] { display: none !important; }

        .mwc-topbar { background: rgba(255,255,255,.92); border-bottom: 1px solid var(--mwc-line); }
        .mwc-topbar-in {
            display: flex; align-items: center; justify-content: space-between; gap: 12px;
            height: 64px; padding: 0 24px; max-width: 1228px; margin: 0 auto;
        }
        .mwc-logo { font-weight: 800; font-size: 20px; letter-spacing: -0.02em; display: inline-flex; align-items: center; min-height: 44px; }
        .mwc-logo span { color: var(--mwc-purple); }
        .mwc-logo img { height: 28px; width: auto; max-width: 170px; display: block; }
        .mwc-top-links { display: flex; align-items: center; gap: 6px; }
        .mwc-top-link {
            font-weight: 600; font-size: 14.5px; color: var(--mwc-muted);
            min-height: 44px; display: inline-flex; align-items: center; padding: 0 12px; border-radius: 10px;
        }
        .mwc-top-link:hover { color: var(--mwc-ink); background: var(--mwc-bg); }
        .mwc-top-link.is-strong { color: var(--mwc-primary); }

        .mwc-hero { max-width: 780px; margin: 0 auto; padding: 28px 24px 0; text-align: center; }
        .mwc-hero .mwc-steps { margin-bottom: 30px; }
        .mwc-hero h1 {
            font-size: clamp(28px, 5vw, 44px); line-height: 1.1; font-weight: 800;
            letter-spacing: -0.03em; margin: 0 0 14px; text-wrap: balance;
        }
        .mwc-hero h1 em { font-style: normal; color: var(--mwc-primary); }
        .mwc-hero-sub { font-size: 17px; line-height: 1.5; color: var(--mwc-muted); margin: 0 auto 18px; max-width: 600px; text-wrap: pretty; }

        /* ---- AI / blank shortcut ---- */
        .mwc-ai {
            max-width: 1180px; margin: 28px auto 0; padding: 0 24px;
        }
        .mwc-ai-in {
            display: flex; align-items: center; gap: 16px; padding: 16px 18px 16px 20px;
            background: #fff; border: 1px solid var(--mwc-line); border-radius: 16px;
        }
        .mwc-ai-ic {
            width: 44px; height: 44px; flex: none; border-radius: 13px; display: flex; align-items: center; justify-content: center;
            color: #fff; background: linear-gradient(135deg, var(--mwc-purple), var(--mwc-pink));
        }
        .mwc-ai-txt { flex: 1; min-width: 0; }
        .mwc-ai-txt strong { display: block; font-size: 15.5px; font-weight: 700; letter-spacing: -0.01em; }
        .mwc-ai-txt span { display: block; font-size: 14px; color: var(--mwc-muted); margin-top: 2px; line-height: 1.45; }

        /* ---- Filter bar ---- */
        .mwc-filter {
            position: sticky; top: 0; z-index: 20; margin-top: 22px;
            background: rgba(250,248,252,.94); backdrop-filter: saturate(140%) blur(8px);
            border-bottom: 1px solid transparent;
        }
        .mwc-filter.is-stuck { border-bottom-color: var(--mwc-line); }
        .mwc-filter-in { max-width: 1228px; margin: 0 auto; padding: 12px 24px; display: flex; align-items: center; gap: 14px; }
        .mwc-search { position: relative; flex: 0 0 250px; }
        .mwc-search svg { position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: var(--mwc-muted); pointer-events: none; }
        .mwc-search input {
            width: 100%; min-height: 44px; padding: 0 14px 0 40px; border: 1px solid var(--mwc-field-line);
            border-radius: 999px; background: #fff; font-family: inherit; font-size: 15px; color: var(--mwc-ink);
        }
        .mwc-search input:focus { outline: none; border-color: var(--mwc-primary); box-shadow: 0 0 0 3px rgba(13,110,253,.16); }
        .mwc-chips {
            display: flex; gap: 8px; flex: 1; min-width: 0; overflow-x: auto; padding: 2px;
            scrollbar-width: none; -webkit-overflow-scrolling: touch;
        }
        .mwc-chips::-webkit-scrollbar { display: none; }
        .mwc-chip {
            flex: none; min-height: 44px; padding: 0 16px; border-radius: 999px; cursor: pointer;
            border: 1px solid var(--mwc-field-line); background: #fff; color: var(--mwc-ink);
            font-family: inherit; font-size: 14px; font-weight: 600; white-space: nowrap;
            transition: background .15s ease, border-color .15s ease, color .15s ease;
        }
        .mwc-chip:hover { border-color: var(--mwc-primary); color: var(--mwc-primary); }
        .mwc-chip[aria-pressed="true"] { background: var(--mwc-ink); border-color: var(--mwc-ink); color: #fff; }

        .mwc-count { max-width: 1228px; margin: 14px auto 0; padding: 0 24px; font-size: 13.5px; font-weight: 600; color: var(--mwc-muted); }

        /* ---- Grid ---- */
        .mwc-grid {
            max-width: 1228px; margin: 14px auto 56px; padding: 0 24px;
            display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 24px;
        }
        .mwc-card {
            position: relative; background: #fff; border: 1px solid var(--mwc-line); border-radius: 18px;
            overflow: hidden; display: flex; flex-direction: column;
            transition: transform .18s ease, box-shadow .18s ease, border-color .18s ease;
        }
        .mwc-card:hover, .mwc-card:focus-within {
            transform: translateY(-3px);
            box-shadow: 0 18px 40px -20px rgba(13,110,253,.45);
            border-color: #bcd6ff;
        }
        .mwc-thumb { aspect-ratio: 16 / 10; width: 100%; overflow: hidden; position: relative; background: #f1eef6; border-bottom: 1px solid var(--mwc-line); }
        .mwc-thumb img { width: 100%; height: 100%; object-fit: cover; object-position: top center; display: block; }
        @media (hover: hover) {
            /* Full-page screenshots scroll gently on hover, so the visitor can
               see the whole template before choosing it. */
            .mwc-thumb img { transition: object-position 4s ease-in-out; }
            .mwc-card:hover .mwc-thumb img { object-position: bottom center; }
        }
        .mwc-body { padding: 18px 20px 20px; display: flex; flex-direction: column; flex: 1; }
        .mwc-tag { font-size: 11.5px; font-weight: 700; letter-spacing: .06em; text-transform: uppercase; margin-bottom: 6px; }
        .mwc-card h2 { margin: 0 0 6px; font-size: 20px; font-weight: 800; letter-spacing: -0.02em; }
        .mwc-card p { margin: 0 0 16px; font-size: 14.5px; line-height: 1.5; color: var(--mwc-muted); flex: 1; }
        /* The CTA's ::after stretches over the card: the whole card is one tap target. */
        .mwc-card .mwc-cta::after { content: ''; position: absolute; inset: 0; border-radius: 18px; }
        .mwc-card .mwc-cta { box-shadow: none; }

        .mwc-none { max-width: 520px; margin: 30px auto 70px; padding: 0 24px; text-align: center; }
        .mwc-none h2 { font-size: 20px; font-weight: 800; letter-spacing: -0.02em; margin: 0 0 6px; }
        .mwc-none p { font-size: 15px; color: var(--mwc-muted); margin: 0 0 18px; }

        .mwc-foot { text-align: center; color: var(--mwc-muted); font-size: 14px; padding: 0 24px 48px; }
        .mwc-foot a { color: var(--mwc-primary); font-weight: 600; display: inline-flex; align-items: center; min-height: 44px; padding: 0 4px; }

        @media (max-width: 720px) {
            .mwc-topbar-in { padding: 0 16px; }
            .mwc-hero { padding: 20px 16px 0; }
            .mwc-hero .mwc-steps { margin-bottom: 22px; }
            .mwc-hero-sub { font-size: 15.5px; }
            .mwc-ai { padding: 0 16px; margin-top: 22px; }
            .mwc-ai-in { flex-wrap: wrap; padding: 16px; }
            .mwc-ai-in .mwc-cta { width: 100%; }
            .mwc-filter-in { flex-direction: column; align-items: stretch; gap: 10px; padding: 10px 16px; }
            .mwc-search { flex: none; }
            .mwc-chips { margin: 0 -16px; padding: 2px 16px; }
            .mwc-count { padding: 0 16px; }
            /* Two compact columns: 50+ templates stay scannable on a phone. */
            .mwc-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; padding: 0 16px; margin-bottom: 40px; }
            .mwc-card { border-radius: 14px; }
            .mwc-body { padding: 12px 12px 12px; }
            .mwc-tag { font-size: 10px; margin-bottom: 4px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
            .mwc-card h2 { font-size: 15.5px; margin-bottom: 10px; }
            .mwc-card p { display: none; }
            .mwc-card .mwc-cta { min-height: 44px; padding: 0 8px; font-size: 13.5px; border-radius: 10px; margin-top: auto; }
            .mwc-card .mwc-cta svg { display: none; }
        }
    </style>
    @include('saaspanel::partials.flow-styles')
</head>
<body>
    <header class="mwc-topbar">
        <div class="mwc-topbar-in">
            <a class="mwc-logo" href="/" aria-label="{{ $brand }}">
                @if ($brandLogo)
                    <img src="{{ $brandLogo }}" alt="{{ $brand }}">
                @else
                    micro<span>weber</span>
                @endif
            </a>
            <nav class="mwc-top-links" aria-label="{{ __('Account') }}">
                @if ($isAuthed)
                    <a class="mwc-top-link is-strong" href="{{ route('saas.projects') }}">{{ __('My websites') }}</a>
                @else
                    <a class="mwc-top-link is-strong" href="{{ route('saas.auth.login') }}">{{ __('Sign in') }}</a>
                @endif
            </nav>
        </div>
    </header>

    <section class="mwc-hero">
        @include('saaspanel::partials.flow-steps', ['current' => 1])
        <h1>{{ __('Pick a template.') }} <em>{{ __('Your site is live in about a minute.') }}</em></h1>
        <p class="mwc-hero-sub">{{ __('Every template comes with ready-made pages and sample content. Change anything later with drag & drop — no coding.') }}</p>
        <ul class="mwc-trust">
            @foreach ([__('Free to start'), __('No credit card needed'), __('Free web address included')] as $point)
                <li>
                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true"><circle cx="8" cy="8" r="7" fill="currentColor" opacity=".14"/><path d="M4.8 8.3l2.1 2.1 4.3-4.6" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    {{ $point }}
                </li>
            @endforeach
        </ul>
    </section>

    @if ($hasBlank)
        <section class="mwc-ai" aria-label="{{ __('Build with AI') }}">
            <div class="mwc-ai-in">
                <span class="mwc-ai-ic" aria-hidden="true">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none"><path d="M12 3l1.9 5.1L19 10l-5.1 1.9L12 17l-1.9-5.1L5 10l5.1-1.9L12 3zM19 15l.8 2.2L22 18l-2.2.8L19 21l-.8-2.2L16 18l2.2-.8L19 15z" fill="currentColor"/></svg>
                </span>
                <div class="mwc-ai-txt">
                    <strong>{{ __('Not sure which one? Describe your website instead.') }}</strong>
                    <span>{{ __('Tell us what you need in a sentence and the built-in AI assistant builds the pages for you.') }}</span>
                </div>
                <a class="mwc-cta mwc-cta-ghost" href="{{ route('saas.create.start', ['template' => 'Base', 'ai' => 1]) }}">
                    {{ __('Build with AI') }}
                    <svg width="15" height="15" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M3 8h10M9 4l4 4-4 4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </a>
            </div>
        </section>
    @endif

    <div class="mwc-filter" id="mwc-filter">
        <div class="mwc-filter-in">
            <label class="mwc-search">
                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true"><circle cx="7" cy="7" r="4.6" stroke="currentColor" stroke-width="1.6"/><path d="M10.6 10.6L14 14" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
                <input type="search" id="mwc-q" placeholder="{{ __('Search templates') }}" aria-label="{{ __('Search templates') }}" autocomplete="off">
            </label>
            <div class="mwc-chips" role="group" aria-label="{{ __('Filter by category') }}">
                <button type="button" class="mwc-chip" data-cat="" aria-pressed="true">{{ __('All') }}</button>
                @foreach ($categories as $catKey => $catLabel)
                    <button type="button" class="mwc-chip" data-cat="{{ $catKey }}" aria-pressed="false">{{ $catLabel }}</button>
                @endforeach
            </div>
        </div>
    </div>

    <p class="mwc-count" id="mwc-count" aria-live="polite"
       data-one="{{ __('1 template') }}" data-many="{{ __(':count templates', ['count' => '__N__']) }}">
        {{ __(':count templates', ['count' => count($templates)]) }}
    </p>

    <main class="mwc-grid" id="mwc-grid">
        @foreach ($templates as $key => $meta)
            @php
                $preview = TemplateCatalog::thumbUrl($key);
                $category = $meta['category'] ?? '';
                $haystack = strtolower($meta['label'] . ' ' . $meta['tagline'] . ' ' . $meta['description'] . ' ' . ($categories[$category] ?? ''));
            @endphp
            <article class="mwc-card" data-cat="{{ $category }}" data-search="{{ $haystack }}">
                <div class="mwc-thumb">
                    @if ($preview)
                        <img src="{{ $preview }}" alt="" width="640" height="400"
                             loading="{{ $loop->index < 3 ? 'eager' : 'lazy' }}" decoding="async">
                    @endif
                </div>
                <div class="mwc-body">
                    <div class="mwc-tag" style="color: {{ $meta['accent'] }}">{{ $meta['tagline'] }}</div>
                    <h2>{{ $meta['label'] }}</h2>
                    <p>{{ $meta['description'] }}</p>
                    <a class="mwc-cta mwc-cta-primary mwc-cta-block" href="{{ route('saas.create.start', ['template' => $key]) }}"
                       aria-label="{{ __('Use the :name template', ['name' => $meta['label']]) }}">
                        {{ __('Use this template') }}
                        <svg width="15" height="15" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M3 8h10M9 4l4 4-4 4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </a>
                </div>
            </article>
        @endforeach
    </main>

    <div class="mwc-none" id="mwc-none" hidden>
        <h2>{{ __('No templates match that') }}</h2>
        <p>{{ __('Try a different word, or browse everything — any template can be reshaped into any kind of site.') }}</p>
        <button type="button" class="mwc-cta mwc-cta-ghost" id="mwc-reset">{{ __('Show all templates') }}</button>
    </div>

    <footer class="mwc-foot">
        @if ($isAuthed)
            <a href="{{ route('saas.projects') }}">&larr; {{ __('Back to My websites') }}</a>
        @else
            {{ __('Already have an account?') }} <a href="{{ route('saas.auth.login') }}">{{ __('Sign in') }}</a>
        @endif
    </footer>

    <script>
        (function () {
            'use strict';
            var cards = Array.prototype.slice.call(document.querySelectorAll('#mwc-grid .mwc-card'));
            var chips = Array.prototype.slice.call(document.querySelectorAll('.mwc-chip'));
            var input = document.getElementById('mwc-q');
            var count = document.getElementById('mwc-count');
            var none = document.getElementById('mwc-none');
            var bar = document.getElementById('mwc-filter');
            var activeCat = '';

            function apply() {
                var q = (input.value || '').trim().toLowerCase();
                var shown = 0;
                cards.forEach(function (card) {
                    var okCat = activeCat === '' || card.getAttribute('data-cat') === activeCat;
                    var okText = q === '' || (card.getAttribute('data-search') || '').indexOf(q) !== -1;
                    var visible = okCat && okText;
                    card.hidden = !visible;
                    if (visible) { shown++; }
                });
                count.textContent = shown === 1
                    ? count.getAttribute('data-one')
                    : count.getAttribute('data-many').replace('__N__', String(shown));
                none.hidden = shown !== 0;
            }

            function setCat(cat) {
                activeCat = cat;
                chips.forEach(function (chip) {
                    chip.setAttribute('aria-pressed', chip.getAttribute('data-cat') === cat ? 'true' : 'false');
                });
                apply();
            }

            chips.forEach(function (chip) {
                chip.addEventListener('click', function () { setCat(chip.getAttribute('data-cat') || ''); });
            });
            input.addEventListener('input', apply);
            document.getElementById('mwc-reset').addEventListener('click', function () {
                input.value = '';
                setCat('');
                input.focus();
            });

            // Hairline under the filter bar only once it is actually stuck.
            if ('IntersectionObserver' in window) {
                var sentinel = document.createElement('div');
                bar.parentNode.insertBefore(sentinel, bar);
                new IntersectionObserver(function (entries) {
                    bar.classList.toggle('is-stuck', !entries[0].isIntersecting);
                }).observe(sentinel);
            }
        })();
    </script>
</body>
</html>
