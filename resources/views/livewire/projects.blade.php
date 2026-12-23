@php
    use Modules\SaasPanel\Models\Website;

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

        .mwc-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 18px; }

        .mwc-card {
            background: #fff; border: 1px solid var(--mwc-line); border-radius: 16px;
            box-shadow: var(--mwc-card-shadow); overflow: hidden; display: flex; flex-direction: column;
            transition: box-shadow .18s ease, transform .18s ease, border-color .18s ease;
        }
        .mwc-card:hover { border-color: var(--mwc-field-line); transform: translateY(-2px);
            box-shadow: 0 2px 4px rgba(20,16,25,.05), 0 18px 40px -20px rgba(116,0,144,.28); }

        .mwc-card-top {
            position: relative; height: 128px; display: flex; align-items: center; justify-content: center;
            background: linear-gradient(135deg, #f3ecf7 0%, #fbeef3 100%); border-bottom: 1px solid var(--mwc-line);
        }
        .mwc-card-glyph { width: 46px; height: 46px; opacity: .8; }
        .mwc-badge {
            position: absolute; top: 12px; right: 12px; display: inline-flex; align-items: center; gap: 6px;
            padding: 4px 10px; border-radius: 999px; font-size: 12px; font-weight: 700; letter-spacing: .01em;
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
        .mwc-card-addr { font-size: 13.5px; font-weight: 600; color: var(--mwc-purple); word-break: break-all; }
        .mwc-card-addr:hover { text-decoration: underline; }
        .mwc-card-meta { font-size: 12.5px; color: var(--mwc-muted); margin-top: 2px; }

        .mwc-card-actions { display: flex; gap: 8px; margin-top: 14px; flex-wrap: wrap; }
        .mwc-act {
            display: inline-flex; align-items: center; justify-content: center; gap: 7px; flex: 1; min-width: 120px;
            min-height: 42px; padding: 0 14px; border-radius: 10px; font-family: inherit; font-size: 13.5px;
            font-weight: 700; cursor: pointer; border: 1px solid transparent; transition: background .15s, border-color .15s, color .15s;
        }
        .mwc-act-primary { background: var(--mwc-ink); color: #fff; }
        .mwc-act-primary:hover { background: var(--mwc-purple); }
        .mwc-act-ghost { background: #fff; color: var(--mwc-ink); border-color: var(--mwc-field-line); }
        .mwc-act-ghost:hover { border-color: var(--mwc-purple); color: var(--mwc-purple); }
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
        .mwc-empty p { font-size: 15px; color: var(--mwc-muted); margin: 0 0 22px; }
        .mwc-empty .mwc-btn { width: auto; display: inline-flex; min-height: 48px; padding: 0 22px; font-size: 15px; border-radius: 12px; }

        /* Custom-domain chip */
        .mwc-domain-chip { display: inline-flex; align-items: center; gap: 7px; margin-top: 8px; font-size: 12.5px; color: var(--mwc-muted); }
        .mwc-domain-chip span { font-weight: 600; color: var(--mwc-ink); word-break: break-all; }
        .mwc-domain-chip em { font-style: normal; font-weight: 700; font-size: 11px; padding: 2px 7px; border-radius: 999px; }
        .mwc-domain-chip em.is-ok { background: #e7f8ef; color: #12805a; }
        .mwc-domain-chip em.is-pending { background: #fff3e0; color: #b5661a; }
        .mwc-act-wide { flex-basis: 100%; }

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
            position: absolute; top: 14px; right: 14px; width: 34px; height: 34px; border: 0; background: var(--mwc-bg);
            border-radius: 9px; font-size: 22px; line-height: 1; color: var(--mwc-muted); cursor: pointer;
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
        .mwc-modal .mwc-input:focus { outline: none; border-color: var(--mwc-purple); box-shadow: 0 0 0 4px rgba(116,0,144,.12); }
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
            .mwc-head { flex-direction: column; align-items: stretch; }
            .mwc-grid { grid-template-columns: 1fr; }
        }
    </style>
    @endpush

    <div class="mwc-head">
        <div>
            <h1>{{ __('My websites') }}</h1>
            <p>{{ __('All the websites you have created on the platform.') }}</p>
        </div>
    </div>

    @if ($websites->isEmpty())
        <div class="mwc-empty">
            <div class="mwc-empty-ic">
                <svg width="30" height="30" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.6"/><path d="M3 12h18M12 3c2.5 2.4 2.5 15.6 0 18M12 3c-2.5 2.4-2.5 15.6 0 18" stroke="currentColor" stroke-width="1.4"/></svg>
            </div>
            <h2>{{ __('No websites yet') }}</h2>
            <p>{{ __('Create your first website — pick a template and go live in minutes.') }}</p>
            <a class="mwc-btn" href="/create">
                <svg width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M8 3.3v9.4M3.3 8h9.4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
                {{ __('Create a website') }}
            </a>
        </div>
    @else
        <div class="mwc-grid">
            @foreach ($websites as $site)
                @php
                    $meta = $statusMeta[$site->status] ?? ['label' => ucfirst($site->status), 'cls' => 'is-gray'];
                    $isActive = $site->isActive();
                    $isBuilding = in_array($site->status, [Website::STATUS_BUILDING, Website::STATUS_PENDING], true);
                    $adminUrl = $isActive ? $adminUrlFor($site) : null;
                @endphp
                <article class="mwc-card">
                    <div class="mwc-card-top">
                        <span class="mwc-badge {{ $meta['cls'] }}"><span class="dot"></span>{{ $meta['label'] }}</span>
                        <svg class="mwc-card-glyph" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="9" stroke="#9b7cab" stroke-width="1.4"/><path d="M3 12h18M12 3c2.5 2.4 2.5 15.6 0 18M12 3c-2.5 2.4-2.5 15.6 0 18" stroke="#9b7cab" stroke-width="1.2"/></svg>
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
                                <a class="mwc-act mwc-act-primary" href="{{ $adminUrl ?: $site->public_url }}" target="_blank" rel="noopener">
                                    <svg width="15" height="15" viewBox="0 0 16 16" fill="none"><path d="M8 10.5a2.5 2.5 0 100-5 2.5 2.5 0 000 5z" stroke="currentColor" stroke-width="1.3"/><path d="M8 2v1.6M8 12.4V14M2 8h1.6M12.4 8H14M3.8 3.8l1.1 1.1M11.1 11.1l1.1 1.1M12.2 3.8l-1.1 1.1M4.9 11.1l-1.1 1.1" stroke="currentColor" stroke-width="1.2" stroke-linecap="round"/></svg>
                                    {{ __('Edit site') }}
                                </a>
                                <a class="mwc-act mwc-act-ghost" href="{{ $site->public_url }}" target="_blank" rel="noopener">
                                    <svg width="15" height="15" viewBox="0 0 16 16" fill="none"><path d="M9 2.5h4.5V7M13 3L7.5 8.5M11 9.5V13A1.5 1.5 0 019.5 14.5h-6A1.5 1.5 0 012 13V7a1.5 1.5 0 011.5-1.5H7" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                    {{ __('Open') }}
                                </a>
                                <button type="button" class="mwc-act mwc-act-ghost mwc-act-wide" wire:click="openConnect({{ $site->id }})">
                                    <svg width="15" height="15" viewBox="0 0 16 16" fill="none"><path d="M6.5 9.5l3-3M6 5H4.5A2.5 2.5 0 002 7.5v0A2.5 2.5 0 004.5 10H6M10 11h1.5A2.5 2.5 0 0014 8.5v0A2.5 2.5 0 0011.5 6H10" stroke="currentColor" stroke-width="1.3" stroke-linecap="round"/></svg>
                                    {{ $site->custom_domain ? __('Change domain') : __('Connect a domain') }}
                                </button>
                            @elseif ($isBuilding)
                                <a class="mwc-act mwc-act-primary" href="{{ route('filament.profile.pages.building-website') }}?website={{ $site->id }}">
                                    <svg width="15" height="15" viewBox="0 0 16 16" fill="none"><circle cx="8" cy="8" r="6" stroke="currentColor" stroke-width="1.3"/><path d="M8 4.8V8l2 1.4" stroke="currentColor" stroke-width="1.3" stroke-linecap="round"/></svg>
                                    {{ __('View progress') }}
                                </a>
                                <button type="button" class="mwc-act mwc-act-ghost" wire:click="refresh({{ $site->id }})" wire:loading.attr="disabled">
                                    <svg width="15" height="15" viewBox="0 0 16 16" fill="none"><path d="M13.5 8a5.5 5.5 0 10-1.6 3.9M13.5 12.5V9.3H10.3" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                    {{ __('Refresh') }}
                                </button>
                            @else
                                <button type="button" class="mwc-act mwc-act-ghost" wire:click="refresh({{ $site->id }})" wire:loading.attr="disabled">
                                    <svg width="15" height="15" viewBox="0 0 16 16" fill="none"><path d="M13.5 8a5.5 5.5 0 10-1.6 3.9M13.5 12.5V9.3H10.3" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                    {{ __('Retry status') }}
                                </button>
                            @endif
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    @endif

    {{-- Connect-a-domain modal --}}
    @if ($connectWebsiteId && $connectSite)
        <div class="mwc-modal-overlay" wire:click.self="closeConnect" x-data x-on:keydown.escape.window="$wire.closeConnect()">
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
</div>
