@php
    use Modules\SaasPanel\Models\Website;
    use Modules\SaasPanel\Support\TemplateCatalog;

    $statusMeta = [
        Website::STATUS_ACTIVE    => ['label' => __('Active'),    'cls' => 'is-active'],
        Website::STATUS_BUILDING  => ['label' => __('Building'),  'cls' => 'is-building'],
        Website::STATUS_PENDING   => ['label' => __('Pending'),   'cls' => 'is-building'],
        Website::STATUS_ERROR     => ['label' => __('Failed'),    'cls' => 'is-error'],
        Website::STATUS_SUSPENDED => ['label' => __('Suspended'), 'cls' => 'is-gray'],
    ];
@endphp

<div @if ($hasBuilding) wire:poll.6s="refreshBuilding" @endif>
    @push('styles')
    <style>
        .mwc-head { display: flex; align-items: flex-end; justify-content: space-between; gap: 20px; margin-bottom: 26px; }
        .mwc-head h1 { font-size: clamp(26px, 3vw, 34px); font-weight: 800; letter-spacing: -0.03em; margin: 0 0 6px; }
        .mwc-head p { margin: 0; font-size: 15px; color: var(--mwc-muted); }
        .mwc-head-link {
            display: inline-flex; align-items: center; gap: 7px; white-space: nowrap;
            font-size: 14px; font-weight: 600; color: var(--mwc-primary);
            text-decoration: none; padding: 9px 14px; border-radius: 10px;
            border: 1px solid var(--mwc-line); background: #fff; transition: border-color .15s ease, background .15s ease;
        }
        .mwc-head-link:hover { border-color: var(--mwc-field-line); background: #faf6fc; }

        .mwc-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 18px; }

        .mwc-card {
            background: #fff; border: 1px solid var(--mwc-line); border-radius: 16px;
            box-shadow: var(--mwc-card-shadow); overflow: hidden; display: flex; flex-direction: column;
            transition: box-shadow .18s ease, transform .18s ease, border-color .18s ease;
        }
        .mwc-card:hover { border-color: var(--mwc-field-line); transform: translateY(-2px);
            box-shadow: 0 2px 4px rgba(20,16,25,.05), 0 18px 40px -20px rgba(116,0,144,.28); }

        .mwc-card-top {
            position: relative; aspect-ratio: 16 / 9; display: flex; align-items: center; justify-content: center; overflow: hidden;
            background: linear-gradient(135deg, #f3ecf7 0%, #fbeef3 100%); border-bottom: 1px solid var(--mwc-line);
        }
        .mwc-card-top img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; object-position: top center; display: block; }
        .mwc-card-top.is-dim img { filter: grayscale(.5); opacity: .55; }
        .mwc-card-bar { position: absolute; left: 0; right: 0; bottom: 0; height: 4px; background: rgba(13,110,253,.15); overflow: hidden; }
        .mwc-card-bar::after {
            content: ''; position: absolute; top: 0; bottom: 0; width: 40%; border-radius: 4px; background: var(--mwc-primary);
            animation: mwc-indet 1.4s ease-in-out infinite;
        }
        @keyframes mwc-indet { 0% { left: -40%; } 100% { left: 100%; } }
        .mwc-card-glyph { width: 46px; height: 46px; opacity: .8; }
        .mwc-badge {
            position: absolute; top: 12px; right: 12px; z-index: 1; display: inline-flex; align-items: center; gap: 6px;
            padding: 4px 10px; border-radius: 999px; font-size: 12px; font-weight: 700; letter-spacing: .01em;
            box-shadow: 0 1px 3px rgba(20,16,25,.12);
        }
        .mwc-badge .dot { width: 7px; height: 7px; border-radius: 50%; background: currentColor; }
        .mwc-badge.is-active { background: #e7f8ef; color: #12805a; }
        .mwc-badge.is-building { background: #fff3e0; color: #b5661a; }
        .mwc-badge.is-building .dot { animation: mwcpulse 1.1s ease-in-out infinite; }
        .mwc-badge.is-error { background: #ffecef; color: #c01a3b; }
        .mwc-badge.is-gray { background: #eef0f3; color: #5a6270; }
        @keyframes mwcpulse { 0%,100% { opacity: 1; } 50% { opacity: .35; } }

        .mwc-card-body { padding: 16px 18px 18px; display: flex; flex-direction: column; gap: 4px; flex: 1; }
        .mwc-card-name { font-size: 17px; font-weight: 700; letter-spacing: -0.01em; margin: 0; }
        .mwc-card-addr { font-size: 13.5px; font-weight: 600; color: var(--mwc-primary); word-break: break-all; }
        .mwc-card-addr:hover { text-decoration: underline; }
        /* Inline text link: pad the hit area to 44px without moving the layout. */
        a.mwc-card-addr { display: inline-block; align-self: flex-start; padding: 14px 0; margin: -14px 0; }
        .mwc-card-meta { font-size: 12.5px; color: var(--mwc-muted); margin-top: 2px; }

        .mwc-card-actions { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 8px; margin-top: auto; padding-top: 14px; }
        .mwc-card-actions > :only-child { grid-column: 1 / -1; }
        .mwc-act {
            display: inline-flex; align-items: center; justify-content: center; gap: 7px; min-width: 0; white-space: nowrap;
            min-height: 44px; padding: 0 10px; border-radius: 10px; font-family: inherit; font-size: 14px;
            font-weight: 700; cursor: pointer; border: 1px solid transparent; transition: background .15s, border-color .15s, color .15s;
        }
        .mwc-act-primary { background: var(--mwc-primary); color: #fff; }
        .mwc-act-primary:hover { background: var(--mwc-primary-hover); }
        .mwc-act-ghost { background: #fff; color: var(--mwc-ink); border-color: var(--mwc-field-line); }
        .mwc-act-ghost:hover { border-color: var(--mwc-primary); color: var(--mwc-primary); }
        .mwc-act[disabled] { opacity: .6; cursor: progress; }

        /* Active-site actions: Edit site is the primary CTA, everything else
           (Admin panel, View site, domain, delete) folds into a "More" menu. */
        [x-cloak] { display: none !important; }
        .mwc-actions-row { display: flex; gap: 8px; margin-top: auto; padding-top: 14px; }
        .mwc-actions-row .mwc-act-primary { flex: 1 1 auto; min-width: 0; }
        .mwc-more { position: relative; flex: none; }
        .mwc-more-btn { width: 46px; padding: 0; }
        .mwc-more-btn svg { pointer-events: none; }
        .mwc-more[data-open="true"] .mwc-more-btn { border-color: var(--mwc-primary); color: var(--mwc-primary); }
        .mwc-more-menu {
            position: absolute; right: 0; bottom: calc(100% + 8px); z-index: 20; min-width: 208px;
            background: #fff; border: 1px solid var(--mwc-line); border-radius: 12px;
            box-shadow: 0 16px 40px -14px rgba(20,16,25,.34); padding: 6px; display: flex; flex-direction: column;
        }
        .mwc-more-item {
            display: flex; align-items: center; gap: 10px; width: 100%; min-height: 44px; padding: 0 12px;
            border: 0; background: none; border-radius: 9px; font-family: inherit; font-size: 14px; font-weight: 600;
            color: var(--mwc-ink); text-align: left; text-decoration: none; cursor: pointer; white-space: nowrap;
        }
        .mwc-more-item:hover { background: var(--mwc-bg); }
        .mwc-more-item svg { flex: none; color: var(--mwc-muted); }
        .mwc-more-item.is-danger { color: #c01a3b; }
        .mwc-more-item.is-danger svg { color: #c01a3b; }
        .mwc-more-item.is-danger:hover { background: #ffecef; }
        .mwc-more-sep { height: 1px; margin: 5px 6px; background: var(--mwc-line); }

        /* "Create another" tile closing the grid */
        .mwc-card-new {
            display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 10px; text-align: center;
            min-height: 220px; padding: 24px; border: 2px dashed var(--mwc-field-line); border-radius: 16px;
            color: var(--mwc-muted); font-weight: 700; font-size: 15px; transition: border-color .15s, color .15s, background .15s;
        }
        .mwc-card-new:hover { border-color: var(--mwc-primary); color: var(--mwc-primary); background: #fff; }
        .mwc-card-new-ic { width: 48px; height: 48px; border-radius: 50%; display: flex; align-items: center; justify-content: center; background: var(--mwc-primary-soft); color: var(--mwc-primary); }
        .mwc-card-new small { font-size: 13px; font-weight: 500; color: var(--mwc-muted); }
        .mwc-act svg { flex: none; }
        .mwc-card-err { margin-top: 10px; font-size: 12.5px; color: #c01a3b; background: #ffecef; border-radius: 9px; padding: 8px 10px; }

        /* Empty state */
        .mwc-empty {
            background: #fff; border: 1px solid var(--mwc-line); border-radius: 18px; box-shadow: var(--mwc-card-shadow);
            padding: 56px 28px; text-align: center; max-width: 560px; margin: 8px auto 0;
        }
        .mwc-empty-ic {
            width: 64px; height: 64px; margin: 0 auto 18px; border-radius: 18px; display: flex; align-items: center; justify-content: center;
            background: linear-gradient(135deg, var(--mwc-purple), var(--mwc-pink)); color: #fff;
        }
        .mwc-empty h2 { font-size: 21px; font-weight: 800; letter-spacing: -0.02em; margin: 0 0 8px; }
        .mwc-empty p { font-size: 15px; line-height: 1.5; color: var(--mwc-muted); margin: 0 auto 22px; max-width: 400px; }
        .mwc-empty-steps { list-style: none; margin: 26px auto 0; padding: 22px 0 0; border-top: 1px solid var(--mwc-line); display: grid; grid-template-columns: repeat(3, 1fr); gap: 12px; }
        .mwc-empty-steps li { font-size: 13.5px; line-height: 1.4; color: var(--mwc-muted); }
        .mwc-empty-steps b { display: flex; align-items: center; justify-content: center; width: 28px; height: 28px; margin: 0 auto 8px; border-radius: 50%; background: var(--mwc-primary-soft); color: var(--mwc-primary); font-size: 13px; }
        .mwc-empty-steps strong { display: block; color: var(--mwc-ink); font-size: 14px; }

        /* Custom-domain chip */
        .mwc-domain-chip { display: inline-flex; align-items: center; gap: 7px; margin-top: 8px; font-size: 12.5px; color: var(--mwc-muted); }
        .mwc-domain-chip span { font-weight: 600; color: var(--mwc-ink); word-break: break-all; }
        .mwc-domain-chip em { font-style: normal; font-weight: 700; font-size: 11px; padding: 2px 7px; border-radius: 999px; }
        .mwc-domain-chip em.is-ok { background: #e7f8ef; color: #12805a; }
        .mwc-domain-chip em.is-pending { background: #fff3e0; color: #b5661a; }
        .mwc-modal-actions .mwc-act { padding: 0 14px; }

        /* Modal */
        .mwc-modal-overlay {
            position: fixed; inset: 0; z-index: 80; background: rgba(20,16,25,.46);
            display: flex; align-items: center; justify-content: center; padding: 20px;
            backdrop-filter: blur(2px);
        }
        .mwc-modal {
            position: relative; background: #fff; border-radius: 18px; width: 100%; max-width: 460px;
            box-shadow: 0 24px 60px -20px rgba(20,16,25,.5); padding: 26px 26px 24px; max-height: 92vh; overflow: auto;
        }
        .mwc-modal-x {
            position: absolute; top: 10px; right: 10px; width: 44px; height: 44px; border: 0; background: var(--mwc-bg);
            border-radius: 11px; font-size: 22px; line-height: 1; color: var(--mwc-muted); cursor: pointer;
        }
        .mwc-modal-x:hover { background: var(--mwc-line); color: var(--mwc-ink); }
        .mwc-modal h2 { font-size: 20px; font-weight: 800; letter-spacing: -0.02em; margin: 0 0 6px; }
        .mwc-modal-sub { font-size: 14px; color: var(--mwc-muted); margin: 0 0 18px; }
        .mwc-modal-sub strong { color: var(--mwc-ink); }
        .mwc-modal-note { border-radius: 11px; padding: 11px 13px; font-size: 13.5px; font-weight: 600; margin-bottom: 16px; }
        .mwc-modal-note.is-ok { background: #e7f8ef; color: #12805a; }
        .mwc-modal-note.is-err { background: #ffecef; color: #c01a3b; }
        .mwc-modal .mwc-label { display: block; font-size: 13.5px; font-weight: 600; margin-bottom: 7px; }
        .mwc-modal .mwc-input {
            width: 100%; min-height: 46px; padding: 0 13px; font-size: 15px; font-family: inherit; color: var(--mwc-ink);
            background: #fff; border: 1px solid var(--mwc-field-line); border-radius: 11px;
        }
        .mwc-modal .mwc-input:focus { outline: none; border-color: var(--mwc-primary); box-shadow: 0 0 0 3px rgba(13,110,253,.16); }
        .mwc-modal .mwc-input { font-size: 16px; }
        .mwc-modal h2 { padding-right: 44px; }
        .mwc-modal .mwc-error { display: block; color: var(--mwc-pink); font-size: 13px; font-weight: 500; margin-top: 6px; }

        .mwc-dns { margin-top: 16px; background: var(--mwc-bg); border: 1px solid var(--mwc-line); border-radius: 12px; padding: 14px 15px; }
        .mwc-dns-h { font-size: 12px; font-weight: 800; letter-spacing: .06em; text-transform: uppercase; color: var(--mwc-muted); margin-bottom: 8px; }
        .mwc-dns p { font-size: 13px; color: var(--mwc-ink); margin: 0 0 8px; }
        .mwc-dns ul { list-style: none; margin: 0 0 8px; padding: 0; display: flex; flex-direction: column; gap: 7px; }
        .mwc-dns li { font-size: 13px; display: flex; align-items: center; gap: 7px; flex-wrap: wrap; }
        .mwc-dns code { font-family: ui-monospace, Menlo, Consolas, monospace; background: #fff; border: 1px solid var(--mwc-field-line); border-radius: 6px; padding: 1px 6px; font-size: 12.5px; }
        .mwc-dns em { font-style: normal; color: var(--mwc-muted); font-size: 12px; }
        .mwc-tag { font-weight: 800; font-size: 11px; color: var(--mwc-purple); background: #f3ecf7; border-radius: 5px; padding: 2px 6px; }
        .mwc-dns-foot { font-size: 12px; color: var(--mwc-muted); margin: 0; }

        .mwc-modal-actions { display: flex; gap: 10px; margin-top: 20px; }
        .mwc-modal-actions .mwc-act { flex: 1; min-height: 46px; }

        @media (max-width: 640px) {
            .mwc-head { flex-direction: column; align-items: stretch; margin-bottom: 20px; }
            .mwc-grid { grid-template-columns: 1fr; }
            .mwc-card-new { min-height: 120px; flex-direction: row; text-align: left; justify-content: flex-start; }
            .mwc-empty { padding: 40px 20px 28px; }
            .mwc-empty .mwc-cta { width: 100%; }
            .mwc-empty-steps { grid-template-columns: 1fr; text-align: left; gap: 14px; }
            .mwc-empty-steps li { display: grid; grid-template-columns: 28px 1fr; column-gap: 12px; align-items: start; }
            .mwc-empty-steps b { margin: 0; grid-row: span 2; }
            .mwc-modal { padding: 22px 18px 18px; }
        }
    </style>
    @endpush

    <div class="mwc-head">
        <div>
            <h1>{{ __('My websites') }}</h1>
            <p>
                @if ($websites->isEmpty())
                    {{ __('Your websites will live here.') }}
                @else
                    {{ trans_choice('{1} :count website|[2,*] :count websites', $websites->count(), ['count' => $websites->count()]) }}
                    · {{ __('edit, manage and connect a domain.') }}
                @endif
            </p>
        </div>
        <a class="mwc-head-link" href="{{ route('saas.projects.plans') }}">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M3 9h18M7 3v2M17 3v2M5 5h14a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2Z" stroke="currentColor" stroke-width="1.5"/></svg>
            {{ __('Plans & pricing') }}
        </a>
    </div>

    {{-- Outcome of the create step (e.g. provisioning failed, or reserved pending checkout). --}}
    @if (session('mwc_error'))
        <div class="mwc-notice is-err" role="alert">{{ session('mwc_error') }}</div>
    @endif
    @if (session('mwc_notice'))
        <div class="mwc-notice is-info" role="status">{{ session('mwc_notice') }}</div>
    @endif

    @if ($websites->isEmpty())
        <div class="mwc-empty">
            <div class="mwc-empty-ic">
                <svg width="30" height="30" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.6"/><path d="M3 12h18M12 3c2.5 2.4 2.5 15.6 0 18M12 3c-2.5 2.4-2.5 15.6 0 18" stroke="currentColor" stroke-width="1.4"/></svg>
            </div>
            <h2>{{ __('Create your first website') }}</h2>
            <p>{{ __('Pick a template, give it a name, and it is live in about a minute. Free to start — no credit card.') }}</p>
            <a class="mwc-cta mwc-cta-primary mwc-cta-lg" href="{{ route('saas.create.gallery') }}">
                {{ __('Choose a template') }}
                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M3 8h10M9 4l4 4-4 4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </a>
            <ol class="mwc-empty-steps">
                <li><b>1</b><strong>{{ __('Choose a template') }}</strong>{{ __('50+ designs with ready pages') }}</li>
                <li><b>2</b><strong>{{ __('Name your site') }}</strong>{{ __('Get a free web address') }}</li>
                <li><b>3</b><strong>{{ __('Start editing') }}</strong>{{ __('Drag & drop, or ask the AI') }}</li>
            </ol>
        </div>
    @else
        <div class="mwc-grid">
            @foreach ($websites as $site)
                @php
                    $meta = $statusMeta[$site->status] ?? ['label' => ucfirst($site->status), 'cls' => 'is-gray'];
                    $isActive = $site->isActive();
                    $isBuilding = in_array($site->status, [Website::STATUS_BUILDING, Website::STATUS_PENDING], true);
                    // JIT SSO: link to local redirect routes that mint a FRESH
                    // token on click, so it can't expire while this page sits
                    // open. (No token is minted at render time.)
                    $liveEditUrl = $isActive ? route('saas.site.liveedit', ['website' => $site->id]) : null;
                    $adminUrl = $isActive ? route('saas.site.admin', ['website' => $site->id]) : null;
                    $isFailed = $site->status === Website::STATUS_ERROR;
                    $thumb = $site->template_name ? TemplateCatalog::thumbUrl((string) $site->template_name) : null;
                @endphp
                <article class="mwc-card">
                    <div class="mwc-card-top {{ $isActive ? '' : 'is-dim' }}">
                        <span class="mwc-badge {{ $meta['cls'] }}"><span class="dot"></span>{{ $meta['label'] }}</span>
                        @if ($thumb)
                            <img src="{{ $thumb }}" alt="" loading="lazy" decoding="async">
                        @else
                            <svg class="mwc-card-glyph" viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="12" cy="12" r="9" stroke="#9b7cab" stroke-width="1.4"/><path d="M3 12h18M12 3c2.5 2.4 2.5 15.6 0 18M12 3c-2.5 2.4-2.5 15.6 0 18" stroke="#9b7cab" stroke-width="1.2"/></svg>
                        @endif
                        @if ($isBuilding)
                            <span class="mwc-card-bar" aria-hidden="true"></span>
                        @endif
                    </div>
                    <div class="mwc-card-body">
                        <h3 class="mwc-card-name">{{ $site->name ?: __('Untitled website') }}</h3>
                        @if ($isActive)
                            <a class="mwc-card-addr" href="{{ $site->public_url }}" target="_blank" rel="noopener">{{ $site->domain }}</a>
                        @else
                            <span class="mwc-card-addr" style="color: var(--mwc-muted);">{{ $site->domain }}</span>
                        @endif
                        <div class="mwc-card-meta">{{ __('Created') }} {{ $site->created_at?->diffForHumans() }}</div>

                        @if ($isActive && $site->custom_domain)
                            <div class="mwc-domain-chip">
                                <svg width="13" height="13" viewBox="0 0 16 16" fill="none"><path d="M6.5 9.5l3-3M6 5H4.5A2.5 2.5 0 002 7.5v0A2.5 2.5 0 004.5 10H6M10 11h1.5A2.5 2.5 0 0014 8.5v0A2.5 2.5 0 0011.5 6H10" stroke="currentColor" stroke-width="1.3" stroke-linecap="round"/></svg>
                                <span>{{ $site->custom_domain }}</span>
                                <em class="{{ $site->custom_domain_status === 'active' ? 'is-ok' : 'is-pending' }}">{{ $site->custom_domain_status === 'active' ? __('connected') : __('pending DNS') }}</em>
                            </div>
                        @endif

                        @if ($site->status === Website::STATUS_ERROR && $site->error_message)
                            <div class="mwc-card-err">{{ \Illuminate\Support\Str::limit($site->error_message, 140) }}</div>
                        @endif

                        <div class="mwc-card-actions">
                            @if ($isActive)
                                {{-- Live Edit is the primary CTA; everything else folds into a "More" menu. --}}
                                <div class="mwc-actions-row" x-data="{ open: false }" :data-open="open" x-on:keydown.escape="open = false">
                                    <a class="mwc-act mwc-act-primary" href="{{ $liveEditUrl ?: $site->public_url }}" target="_blank" rel="noopener">
                                        <svg width="15" height="15" viewBox="0 0 16 16" fill="none"><path d="M11.5 2.5l2 2L6 12l-3 1 1-3 7.5-7.5z" stroke="currentColor" stroke-width="1.3" stroke-linejoin="round"/></svg>
                                        {{ __('Edit site') }}
                                    </a>
                                    <div class="mwc-more" :data-open="open" x-on:click.outside="open = false">
                                        <button type="button" class="mwc-act mwc-act-ghost mwc-more-btn" x-on:click="open = !open"
                                                :aria-expanded="open.toString()" aria-haspopup="true" aria-label="{{ __('More actions') }}">
                                            <svg width="16" height="16" viewBox="0 0 16 16" fill="none"><circle cx="3" cy="8" r="1.4" fill="currentColor"/><circle cx="8" cy="8" r="1.4" fill="currentColor"/><circle cx="13" cy="8" r="1.4" fill="currentColor"/></svg>
                                        </button>
                                        <div class="mwc-more-menu" x-show="open" x-cloak x-transition.opacity role="menu">
                                            <a class="mwc-more-item" role="menuitem" href="{{ $adminUrl ?: ($site->public_url . '/admin') }}" target="_blank" rel="noopener">
                                                <svg width="15" height="15" viewBox="0 0 16 16" fill="none"><rect x="2.3" y="2.3" width="4.6" height="4.6" rx="1" stroke="currentColor" stroke-width="1.4"/><rect x="9.1" y="2.3" width="4.6" height="4.6" rx="1" stroke="currentColor" stroke-width="1.4"/><rect x="2.3" y="9.1" width="4.6" height="4.6" rx="1" stroke="currentColor" stroke-width="1.4"/><rect x="9.1" y="9.1" width="4.6" height="4.6" rx="1" stroke="currentColor" stroke-width="1.4"/></svg>
                                                {{ __('Admin panel') }}
                                            </a>
                                            <a class="mwc-more-item" role="menuitem" href="{{ $site->public_url }}" target="_blank" rel="noopener">
                                                <svg width="15" height="15" viewBox="0 0 16 16" fill="none"><path d="M9 2.5h4.5V7M13 3L7.5 8.5M11 9.5V13A1.5 1.5 0 019.5 14.5h-6A1.5 1.5 0 012 13V7a1.5 1.5 0 011.5-1.5H7" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                                {{ __('View site') }}
                                            </a>
                                            <button type="button" class="mwc-more-item" role="menuitem" x-on:click="open = false" wire:click="openConnect({{ $site->id }})">
                                                <svg width="15" height="15" viewBox="0 0 16 16" fill="none"><path d="M6.5 9.5l3-3M6 5H4.5A2.5 2.5 0 002 7.5v0A2.5 2.5 0 004.5 10H6M10 11h1.5A2.5 2.5 0 0014 8.5v0A2.5 2.5 0 0011.5 6H10" stroke="currentColor" stroke-width="1.3" stroke-linecap="round"/></svg>
                                                {{ $site->custom_domain ? __('Change domain') : __('Add a domain') }}
                                            </button>
                                            <div class="mwc-more-sep" role="separator"></div>
                                            <button type="button" class="mwc-more-item is-danger" role="menuitem" x-on:click="open = false" wire:click="openDelete({{ $site->id }})">
                                                <svg width="15" height="15" viewBox="0 0 16 16" fill="none"><path d="M3 4.5h10M6.2 4.5V3.2A1 1 0 017.2 2.2h1.6a1 1 0 011 1v1.3M12 4.5l-.5 8A1.3 1.3 0 0110.2 13.8H5.8A1.3 1.3 0 014.5 12.5L4 4.5M6.6 7v4M9.4 7v4" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                                {{ __('Delete website') }}
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            @elseif ($isBuilding)
                                <a class="mwc-act mwc-act-primary" href="{{ route('saas.building', ['website' => $site->id]) }}">
                                    <svg width="15" height="15" viewBox="0 0 16 16" fill="none"><circle cx="8" cy="8" r="6" stroke="currentColor" stroke-width="1.3"/><path d="M8 4.8V8l2 1.4" stroke="currentColor" stroke-width="1.3" stroke-linecap="round"/></svg>
                                    {{ __('View progress') }}
                                </a>
                                <button type="button" class="mwc-act mwc-act-ghost" wire:click="refresh({{ $site->id }})" wire:loading.attr="disabled">
                                    <svg width="15" height="15" viewBox="0 0 16 16" fill="none"><path d="M13.5 8a5.5 5.5 0 10-1.6 3.9M13.5 12.5V9.3H10.3" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                    {{ __('Refresh') }}
                                </button>
                            @elseif ($isFailed)
                                {{-- The setup screen explains what happened and carries "Try again". --}}
                                <a class="mwc-act mwc-act-primary" href="{{ route('saas.building', ['website' => $site->id]) }}">
                                    {{ __('Fix setup') }}
                                </a>
                                <button type="button" class="mwc-act mwc-act-ghost" wire:click="refresh({{ $site->id }})" wire:loading.attr="disabled" wire:target="refresh({{ $site->id }})">
                                    <svg width="15" height="15" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M13.5 8a5.5 5.5 0 10-1.6 3.9M13.5 12.5V9.3H10.3" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                    {{ __('Check again') }}
                                </button>
                                {{-- A failed build is a dead end without a way to remove it. --}}
                                <button type="button" class="mwc-act mwc-act-ghost" style="color:#c01a3b;border-color:#f3c2cc;" wire:click="openDelete({{ $site->id }})">
                                    <svg width="15" height="15" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M3 4.5h10M6.2 4.5V3.2A1 1 0 017.2 2.2h1.6a1 1 0 011 1v1.3M12 4.5l-.5 8A1.3 1.3 0 0110.2 13.8H5.8A1.3 1.3 0 014.5 12.5L4 4.5" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                    {{ __('Delete') }}
                                </button>
                            @else
                                <button type="button" class="mwc-act mwc-act-ghost" wire:click="refresh({{ $site->id }})" wire:loading.attr="disabled" wire:target="refresh({{ $site->id }})">
                                    <svg width="15" height="15" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M13.5 8a5.5 5.5 0 10-1.6 3.9M13.5 12.5V9.3H10.3" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                    {{ __('Check status') }}
                                </button>
                            @endif
                        </div>
                    </div>
                </article>
            @endforeach

            <a class="mwc-card-new" href="{{ route('saas.create.gallery') }}">
                <span class="mwc-card-new-ic" aria-hidden="true">
                    <svg width="20" height="20" viewBox="0 0 16 16" fill="none"><path d="M8 3.3v9.4M3.3 8h9.4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
                </span>
                <span>{{ __('Create another website') }}<br><small>{{ __('Pick a template to start') }}</small></span>
            </a>
        </div>
    @endif

    {{-- Connect-a-domain modal --}}
    @if ($connectWebsiteId && $connectSite)
        <div class="mwc-modal-overlay" wire:click.self="closeConnect" x-data x-on:keydown.escape.window="$wire.closeConnect()"
             x-init="$nextTick(() => { const field = $el.querySelector('#mwc-custom-domain'); if (field) { field.focus(); } })">
            <div class="mwc-modal" role="dialog" aria-modal="true" aria-labelledby="mwc-connect-title">
                <button type="button" class="mwc-modal-x" wire:click="closeConnect" aria-label="{{ __('Close') }}">&times;</button>
                <h2 id="mwc-connect-title">{{ __('Connect a domain') }}</h2>
                <p class="mwc-modal-sub">{{ __('Point your own domain at') }} <strong>{{ $connectSite->name ?: $connectSite->domain }}</strong>.</p>

                @if ($connectMessage)
                    <div class="mwc-modal-note {{ $connectOk ? 'is-ok' : 'is-err' }}">{{ $connectMessage }}</div>
                @endif

                <form wire:submit.prevent="connectDomain">
                    <label class="mwc-label" for="mwc-custom-domain">{{ __('Your domain') }}</label>
                    <input id="mwc-custom-domain" type="text" class="mwc-input" wire:model="customDomain"
                           placeholder="www.yourbrand.com" autocomplete="off" autocapitalize="off" spellcheck="false">
                    @error('customDomain') <span class="mwc-error">{{ $message }}</span> @enderror

                    <div class="mwc-dns">
                        <div class="mwc-dns-h">{{ __('DNS setup') }}</div>
                        <p>{{ __('At your domain registrar, add one of these records:') }}</p>
                        <ul>
                            @if ($serverIp)
                                <li><span class="mwc-tag">A</span> <code>@ </code> → <code>{{ $serverIp }}</code> <em>({{ __('root domain') }})</em></li>
                            @endif
                            <li><span class="mwc-tag">CNAME</span> <code>www</code> → <code>{{ $connectSite->domain }}</code></li>
                        </ul>
                        <p class="mwc-dns-foot">{{ __('HTTPS is issued automatically once DNS points here (usually within a few minutes to a few hours).') }}</p>
                    </div>

                    <div class="mwc-modal-actions">
                        <button type="button" class="mwc-act mwc-act-ghost" wire:click="closeConnect">{{ __('Cancel') }}</button>
                        <button type="submit" class="mwc-act mwc-act-primary" wire:loading.attr="disabled" wire:target="connectDomain">
                            <span wire:loading.remove wire:target="connectDomain">{{ __('Connect domain') }}</span>
                            <span wire:loading wire:target="connectDomain">{{ __('Connecting…') }}</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    {{-- Delete-website confirm modal (destructive; destroys the Virtualmin domain). --}}
    @if ($deleteWebsiteId && $deleteSite)
        <div class="mwc-modal-overlay" wire:click.self="closeDelete" x-data x-on:keydown.escape.window="$wire.closeDelete()">
            <div class="mwc-modal" role="dialog" aria-modal="true" aria-labelledby="mwc-delete-title" style="max-width: 440px;">
                <button type="button" class="mwc-modal-x" wire:click="closeDelete" aria-label="{{ __('Close') }}">&times;</button>
                <div style="width:48px;height:48px;border-radius:12px;display:flex;align-items:center;justify-content:center;background:#ffecef;color:#c01a3b;margin-bottom:14px;">
                    <svg width="24" height="24" viewBox="0 0 16 16" fill="none"><path d="M3 4.5h10M6.2 4.5V3.2A1 1 0 017.2 2.2h1.6a1 1 0 011 1v1.3M12 4.5l-.5 8A1.3 1.3 0 0110.2 13.8H5.8A1.3 1.3 0 014.5 12.5L4 4.5M6.6 7v4M9.4 7v4" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </div>
                <h2 id="mwc-delete-title">{{ __('Delete this website?') }}</h2>
                <p class="mwc-modal-sub">
                    {{ __('This permanently removes') }}
                    <strong>{{ $deleteSite->name ?: $deleteSite->domain }}</strong>
                    ({{ $deleteSite->domain }}) {{ __('and all of its content. This cannot be undone.') }}
                </p>

                @if ($deleteError)
                    <div class="mwc-modal-note is-err">{{ $deleteError }}</div>
                @endif

                <div class="mwc-modal-actions">
                    <button type="button" class="mwc-act mwc-act-ghost" wire:click="closeDelete" wire:loading.attr="disabled" wire:target="deleteWebsite">{{ __('Cancel') }}</button>
                    <button type="button" class="mwc-act" style="background:#c01a3b;color:#fff;"
                            wire:click="deleteWebsite({{ $deleteSite->id }})" wire:loading.attr="disabled" wire:target="deleteWebsite">
                        <span wire:loading.remove wire:target="deleteWebsite">{{ __('Delete website') }}</span>
                        <span wire:loading wire:target="deleteWebsite">{{ __('Deleting…') }}</span>
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>
