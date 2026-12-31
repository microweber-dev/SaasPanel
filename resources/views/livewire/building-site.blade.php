@php
    $isReady = $this->isReady();
    $isError = $this->isError();
    $isSlow = $this->isSlow();
    $isBuilding = ! $isReady && ! $isError;
    // Minted SSO link when we have one; otherwise the just-in-time SSO route
    // (mints a fresh token on click), so the success state always has a
    // working "open the editor" button.
    $editHref = $liveEditUrl ?: route('saas.site.liveedit', ['website' => $websiteId]);
    $adminHref = $adminUrl ?: route('saas.site.admin', ['website' => $websiteId]);
@endphp
<div @if ($isBuilding) wire:poll.{{ $isSlow ? '8s' : '3s' }}="tick" @endif>
    @push('styles')
    <style>
        .mwc-build { max-width: 580px; margin: 0 auto; }
        .mwc-build > .mwc-steps { margin-bottom: 26px; }
        .mwc-build-card {
            background: #fff; border: 1px solid var(--mwc-line); border-radius: 20px;
            box-shadow: var(--mwc-card-shadow); padding: 36px 34px 30px; text-align: center;
        }

        .mwc-build-orb {
            width: 84px; height: 84px; margin: 0 auto 20px; border-radius: 24px; position: relative;
            display: flex; align-items: center; justify-content: center; color: #fff;
            background: linear-gradient(135deg, var(--mwc-purple), var(--mwc-pink));
        }
        .mwc-build-orb.is-ready { background: linear-gradient(135deg, #12805a, #1fb27a); animation: mwc-pop .45s cubic-bezier(.2,1.4,.4,1); }
        .mwc-build-orb.is-error { background: linear-gradient(135deg, #c01a3b, #e5484d); }
        .mwc-build-orb::after {
            content: ''; position: absolute; inset: -6px; border-radius: 28px;
            border: 2px solid rgba(116,0,144,.28); animation: mwc-ping 1.6s ease-out infinite;
        }
        .mwc-build-orb.is-ready::after, .mwc-build-orb.is-error::after { display: none; }
        @keyframes mwc-ping { 0% { transform: scale(.92); opacity: .7; } 100% { transform: scale(1.18); opacity: 0; } }
        @keyframes mwc-pop { 0% { transform: scale(.7); opacity: 0; } 100% { transform: scale(1); opacity: 1; } }
        .mwc-build-orb svg { width: 40px; height: 40px; }
        .mwc-spin { animation: mwc-rot 1.1s linear infinite; }
        @keyframes mwc-rot { to { transform: rotate(360deg); } }

        .mwc-build h1 { font-size: clamp(22px, 3vw, 28px); font-weight: 800; letter-spacing: -0.03em; margin: 0 0 8px; text-wrap: balance; }
        .mwc-build-sub { font-size: 15px; color: var(--mwc-muted); margin: 0 auto 22px; max-width: 430px; line-height: 1.5; text-wrap: pretty; }

        /* Site identity chip */
        .mwc-build-site {
            display: flex; align-items: center; gap: 12px; text-align: left; margin: 0 auto 22px;
            background: var(--mwc-bg); border: 1px solid var(--mwc-line); border-radius: 14px; padding: 11px 13px;
        }
        .mwc-build-site-ic {
            width: 58px; height: 40px; flex: none; border-radius: 8px; overflow: hidden; display: flex; align-items: center; justify-content: center;
            background: #fff; border: 1px solid var(--mwc-line); color: var(--mwc-purple);
        }
        .mwc-build-site-ic img { width: 100%; height: 100%; object-fit: cover; object-position: top center; display: block; }
        .mwc-build-site-txt { min-width: 0; flex: 1; }
        .mwc-build-site-name { font-size: 15px; font-weight: 700; margin: 0; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .mwc-build-site-dom { display: block; font-size: 13px; font-weight: 600; color: var(--mwc-muted); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .mwc-build-badge {
            margin-left: auto; flex: none; display: inline-flex; align-items: center; gap: 6px;
            padding: 4px 10px; border-radius: 999px; font-size: 12px; font-weight: 700;
        }
        .mwc-build-badge .dot { width: 7px; height: 7px; border-radius: 50%; background: currentColor; }
        .mwc-build-badge.is-building { background: var(--mwc-warn-soft); color: var(--mwc-warn); }
        .mwc-build-badge.is-building .dot { animation: mwcpulse 1.1s ease-in-out infinite; }
        .mwc-build-badge.is-active { background: var(--mwc-success-soft); color: var(--mwc-success); }
        .mwc-build-badge.is-error { background: var(--mwc-danger-soft); color: var(--mwc-danger); }
        @keyframes mwcpulse { 0%,100% { opacity: 1; } 50% { opacity: .35; } }

        /* Progress */
        .mwc-prog-row { display: flex; align-items: baseline; justify-content: space-between; gap: 12px; margin-bottom: 9px; text-align: left; }
        .mwc-prog-phase { font-size: 14px; font-weight: 700; color: var(--mwc-ink); }
        .mwc-prog-pct { font-size: 13px; font-weight: 700; color: var(--mwc-primary); font-variant-numeric: tabular-nums; }
        .mwc-prog-track { height: 10px; border-radius: 999px; background: var(--mwc-line); overflow: hidden; }
        .mwc-prog-fill {
            height: 100%; border-radius: 999px; transition: width 2.8s linear;
            background: linear-gradient(90deg, var(--mwc-primary), #5aa2ff, var(--mwc-primary));
            background-size: 200% 100%; animation: mwc-shimmer 1.8s linear infinite;
        }
        @keyframes mwc-shimmer { to { background-position: -200% 0; } }

        /* Stage checklist */
        .mwc-stages { list-style: none; margin: 20px 0 0; padding: 0; display: grid; gap: 11px; text-align: left; }
        .mwc-stage { display: flex; align-items: center; gap: 11px; font-size: 14.5px; font-weight: 600; color: var(--mwc-muted); }
        .mwc-stage-ic {
            width: 22px; height: 22px; flex: none; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center;
            border: 1.5px solid var(--mwc-field-line); color: transparent;
        }
        .mwc-stage.is-done { color: var(--mwc-ink); }
        .mwc-stage.is-done .mwc-stage-ic { background: var(--mwc-success-soft); border-color: transparent; color: var(--mwc-success); }
        .mwc-stage.is-current { color: var(--mwc-ink); }
        .mwc-stage.is-current .mwc-stage-ic { border-color: transparent; color: var(--mwc-primary); }
        .mwc-stage.is-current .mwc-stage-ic svg { width: 20px; height: 20px; }

        .mwc-build-leave {
            margin: 22px 0 0; padding-top: 18px; border-top: 1px solid var(--mwc-line);
            font-size: 13.5px; line-height: 1.5; color: var(--mwc-muted);
        }
        .mwc-build-leave a { color: var(--mwc-primary); font-weight: 600; display: inline-block; padding: 13px 2px; margin: -13px 0; }
        .mwc-build-leave a:hover { text-decoration: underline; }
        .mwc-build-slow { text-align: left; }

        /* Ready / error actions */
        .mwc-build-actions { display: flex; flex-direction: column; gap: 10px; margin-top: 4px; }
        .mwc-build-actions-row { display: flex; gap: 10px; }
        .mwc-build-actions-row .mwc-cta { flex: 1; min-width: 0; padding: 0 12px; }
        .mwc-build-redirect { display: inline-flex; align-items: center; gap: 8px; font-size: 13.5px; font-weight: 600; color: var(--mwc-muted); margin: 0 0 16px; }
        .mwc-build-redirect svg { width: 15px; height: 15px; color: var(--mwc-success); }

        @media (max-width: 560px) {
            .mwc-build > .mwc-steps { margin-bottom: 20px; }
            .mwc-build-card { padding: 28px 18px 22px; border-radius: 18px; }
            .mwc-build-actions-row { flex-direction: column; }
        }
    </style>
    @endpush

    <div class="mwc-build">
        @include('saaspanel::partials.flow-steps', ['current' => $isReady ? 4 : 3])

        <div class="mwc-build-card">
            {{-- Status orb --}}
            @if ($isReady)
                <div class="mwc-build-orb is-ready" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none"><path d="M5 12.5l4.2 4.2L19 7" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </div>
            @elseif ($isError)
                <div class="mwc-build-orb is-error" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none"><path d="M12 7.5v5.5M12 16.4v.1" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.8"/></svg>
                </div>
            @else
                <div class="mwc-build-orb" aria-hidden="true">
                    <svg class="mwc-spin" viewBox="0 0 24 24" fill="none"><path d="M12 3a9 9 0 109 9" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"/></svg>
                </div>
            @endif

            {{-- Headline --}}
            <div role="status" aria-live="polite">
                @if ($isReady)
                    <h1>{{ __('Your website is ready!') }}</h1>
                    <p class="mwc-build-sub">
                        @if ($aiPrompt !== '')
                            {{ __('We are opening the editor — the AI assistant will start building from your description.') }}
                        @else
                            {{ __('Everything is set up. Open the editor and make it yours.') }}
                        @endif
                    </p>
                @elseif ($isError)
                    <h1>{{ __('We could not finish setting up your site') }}</h1>
                    <p class="mwc-build-sub">{{ __('Nothing is lost — your web address is still reserved. Trying again usually fixes it.') }}</p>
                @elseif ($isSlow)
                    <h1>{{ __('Still working on it…') }}</h1>
                    <p class="mwc-build-sub">{{ __('This is taking longer than usual, which can happen at busy times. Your site is still being built.') }}</p>
                @else
                    <h1>{{ __('Creating your website') }}</h1>
                    <p class="mwc-build-sub">{{ __('This usually takes about a minute. We will open the editor as soon as it is ready.') }}</p>
                @endif
            </div>

            {{-- Site identity --}}
            <div class="mwc-build-site">
                <span class="mwc-build-site-ic">
                    @if ($templatePreview)
                        <img src="{{ $templatePreview }}" alt="">
                    @else
                        <svg width="19" height="19" viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.5"/><path d="M3 12h18M12 3c2.5 2.4 2.5 15.6 0 18M12 3c-2.5 2.4-2.5 15.6 0 18" stroke="currentColor" stroke-width="1.3"/></svg>
                    @endif
                </span>
                <div class="mwc-build-site-txt">
                    <p class="mwc-build-site-name">{{ $siteName ?: __('Your website') }}</p>
                    <span class="mwc-build-site-dom">{{ $domain }}</span>
                </div>
                @if ($isReady)
                    <span class="mwc-build-badge is-active"><span class="dot"></span>{{ __('Live') }}</span>
                @elseif ($isError)
                    <span class="mwc-build-badge is-error"><span class="dot"></span>{{ __('Failed') }}</span>
                @else
                    <span class="mwc-build-badge is-building"><span class="dot"></span>{{ __('Building') }}</span>
                @endif
            </div>

            @if ($isBuilding)
                {{-- Progress bar + staged checklist --}}
                <div class="mwc-prog-row">
                    <span class="mwc-prog-phase">{{ $phaseLabel }}</span>
                    <span class="mwc-prog-pct">{{ $percent }}%</span>
                </div>
                <div class="mwc-prog-track" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="{{ $percent }}" aria-label="{{ __('Website setup progress') }}">
                    <div class="mwc-prog-fill" style="width: {{ $percent }}%;"></div>
                </div>

                <ol class="mwc-stages">
                    @foreach ($this->stages() as $stageRow)
                        <li class="mwc-stage is-{{ $stageRow['state'] }}">
                            <span class="mwc-stage-ic" aria-hidden="true">
                                @if ($stageRow['state'] === 'done')
                                    <svg width="12" height="12" viewBox="0 0 16 16" fill="none"><path d="M3.5 8.5l3 3 6-6.5" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                @elseif ($stageRow['state'] === 'current')
                                    <svg class="mwc-spin" viewBox="0 0 24 24" fill="none"><path d="M12 3a9 9 0 109 9" stroke="currentColor" stroke-width="2.6" stroke-linecap="round"/></svg>
                                @endif
                            </span>
                            {{ $stageRow['label'] }}
                        </li>
                    @endforeach
                </ol>

                <p class="mwc-build-leave {{ $isSlow ? 'mwc-build-slow' : '' }}">
                    {{ __('No need to wait here — your site keeps building if you leave, and it will be waiting in') }}
                    <a href="{{ route('saas.projects') }}">{{ __('My websites') }}</a>.
                </p>
            @elseif ($isReady)
                @if ($liveEditUrl)
                    {{-- Same-tab auto-redirect into Live Edit (no popup blockers). --}}
                    <div x-data x-init="setTimeout(() => { window.location.href = {{ \Illuminate\Support\Js::from($liveEditUrl) }}; }, 1500)" wire:ignore style="display:none"></div>
                    <p class="mwc-build-redirect">
                        <svg class="mwc-spin" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 3a9 9 0 109 9" stroke="currentColor" stroke-width="2.6" stroke-linecap="round"/></svg>
                        {{ __('Opening the editor…') }}
                    </p>
                @endif

                <div class="mwc-build-actions">
                    {{-- Green: the site already exists — this is a post-success action. --}}
                    <a class="mwc-cta mwc-cta-success mwc-cta-lg mwc-cta-block" href="{{ $editHref }}">
                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M11.5 2.5l2 2L6 12l-3 1 1-3 7.5-7.5z" stroke="currentColor" stroke-width="1.4" stroke-linejoin="round"/></svg>
                        {{ __('Start editing my site') }}
                    </a>
                    <div class="mwc-build-actions-row">
                        <a class="mwc-cta mwc-cta-ghost" href="{{ $publicUrl }}" target="_blank" rel="noopener">
                            <svg width="15" height="15" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M9 2.5h4.5V7M13 3L7.5 8.5M11 9.5V13A1.5 1.5 0 019.5 14.5h-6A1.5 1.5 0 012 13V7a1.5 1.5 0 011.5-1.5H7" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            {{ __('View site') }}
                        </a>
                        <a class="mwc-cta mwc-cta-ghost" href="{{ $adminHref }}">
                            <svg width="15" height="15" viewBox="0 0 16 16" fill="none" aria-hidden="true"><rect x="2.3" y="2.3" width="4.6" height="4.6" rx="1" stroke="currentColor" stroke-width="1.4"/><rect x="9.1" y="2.3" width="4.6" height="4.6" rx="1" stroke="currentColor" stroke-width="1.4"/><rect x="2.3" y="9.1" width="4.6" height="4.6" rx="1" stroke="currentColor" stroke-width="1.4"/><rect x="9.1" y="9.1" width="4.6" height="4.6" rx="1" stroke="currentColor" stroke-width="1.4"/></svg>
                            {{ __('Log in to admin') }}
                        </a>
                    </div>
                </div>
                <p class="mwc-build-leave">
                    <a href="{{ route('saas.projects') }}">{{ __('Go to My websites') }}</a>
                </p>
            @else
                @if ($errorMessage)
                    <div class="mwc-notice is-err" style="text-align:left" role="alert">{{ \Illuminate\Support\Str::limit($errorMessage, 180) }}</div>
                @endif
                <div class="mwc-build-actions">
                    <button type="button" class="mwc-cta mwc-cta-primary mwc-cta-lg mwc-cta-block" wire:click="retry" wire:loading.attr="disabled" wire:target="retry">
                        <span wire:loading.remove wire:target="retry">{{ __('Try again') }}</span>
                        <span wire:loading wire:target="retry">{{ __('Retrying…') }}</span>
                    </button>
                    <a class="mwc-cta mwc-cta-ghost mwc-cta-block" href="{{ route('saas.projects') }}">{{ __('Go to My websites') }}</a>
                </div>
            @endif
        </div>
    </div>
</div>
