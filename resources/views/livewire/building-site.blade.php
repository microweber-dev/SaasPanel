@php
    // Server-rendered first paint (matches the SSE stream via BuildProgress).
    $initStatus = $this->status;
    $isReadyInit = $initStatus === \Modules\SaasPanel\Models\Website::STATUS_ACTIVE;
@endphp
<div>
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
            height: 100%; border-radius: 999px; transition: width .6s ease;
            background: linear-gradient(90deg, var(--mwc-primary), #5aa2ff, var(--mwc-primary));
            background-size: 200% 100%; animation: mwc-shimmer 1.8s linear infinite;
        }
        @keyframes mwc-shimmer { to { background-position: -200% 0; } }

        /* Stage checklist */
        .mwc-stages { list-style: none; margin: 20px 0 0; padding: 0; display: grid; gap: 11px; text-align: left; }
        .mwc-stage { display: flex; align-items: center; gap: 11px; font-size: 14.5px; font-weight: 600; color: var(--mwc-muted); transition: color .3s ease; }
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

    {{--
        The whole progress card is Alpine-owned and driven LIVE by a real
        Server-Sent-Events stream (saas.building.stream). wire:ignore keeps
        Livewire from morphing the subtree out from under Alpine. Seeded with the
        server's first-paint state so it is correct before the stream connects
        (and for the brief moment before Alpine boots).
    --}}
    <div
        wire:ignore
        x-data="mwcBuild({
            streamUrl: @js($streamUrl),
            fallbackLiveEditUrl: @js($fallbackLiveEditUrl),
            fallbackAdminUrl: @js($fallbackAdminUrl),
            status: @js($initStatus),
            percent: @js((int) $this->percent),
            phaseLabel: @js($phaseLabel),
            stages: @js($initialStages),
            slow: @js($this->isSlow()),
            siteName: @js($siteName ?: __('Your website')),
            publicUrl: @js($publicUrl),
            liveEditUrl: @js($liveEditUrl),
            adminUrl: @js($adminUrl),
            projectsUrl: @js(route('saas.projects')),
        })"
        x-init="start()"
    >
        <div class="mwc-build">
            @include('saaspanel::partials.flow-steps', ['current' => $isReadyInit ? 4 : 3])

            <div class="mwc-build-card">
                {{-- Status orb --}}
                <div class="mwc-build-orb" :class="{ 'is-ready': isReady, 'is-error': isError }" aria-hidden="true">
                    <template x-if="isReady">
                        <svg viewBox="0 0 24 24" fill="none"><path d="M5 12.5l4.2 4.2L19 7" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </template>
                    <template x-if="isError">
                        <svg viewBox="0 0 24 24" fill="none"><path d="M12 7.5v5.5M12 16.4v.1" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.8"/></svg>
                    </template>
                    <template x-if="!isReady && !isError">
                        <svg class="mwc-spin" viewBox="0 0 24 24" fill="none"><path d="M12 3a9 9 0 109 9" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"/></svg>
                    </template>
                </div>

                {{-- Headline --}}
                <div role="status" aria-live="polite">
                    <template x-if="isReady">
                        <div>
                            <h1>{{ __('Your website is ready!') }}</h1>
                            <p class="mwc-build-sub" x-text="aiPromptActive
                                ? @js(__('We are opening the editor — the AI assistant will start building from your description.'))
                                : @js(__('Everything is set up. Open the editor and make it yours.'))"></p>
                        </div>
                    </template>
                    <template x-if="isError">
                        <div>
                            <h1>{{ __('We could not finish setting up your site') }}</h1>
                            <p class="mwc-build-sub">{{ __('Nothing is lost — your web address is still reserved. Trying again usually fixes it.') }}</p>
                        </div>
                    </template>
                    <template x-if="!isReady && !isError && slow">
                        <div>
                            <h1>{{ __('Still working on it…') }}</h1>
                            <p class="mwc-build-sub">{{ __('This is taking longer than usual, which can happen at busy times. Your site is still being built.') }}</p>
                        </div>
                    </template>
                    <template x-if="!isReady && !isError && !slow">
                        <div>
                            <h1>{{ __('Creating your website') }}</h1>
                            <p class="mwc-build-sub">{{ __('This usually takes under a minute. We will open the editor as soon as it is ready.') }}</p>
                        </div>
                    </template>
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
                        <p class="mwc-build-site-name" x-text="siteName">{{ $siteName ?: __('Your website') }}</p>
                        <span class="mwc-build-site-dom">{{ $domain }}</span>
                    </div>
                    <template x-if="isReady">
                        <span class="mwc-build-badge is-active"><span class="dot"></span>{{ __('Live') }}</span>
                    </template>
                    <template x-if="isError">
                        <span class="mwc-build-badge is-error"><span class="dot"></span>{{ __('Failed') }}</span>
                    </template>
                    <template x-if="!isReady && !isError">
                        <span class="mwc-build-badge is-building"><span class="dot"></span>{{ __('Building') }}</span>
                    </template>
                </div>

                {{-- BUILDING: live progress bar + staged checklist --}}
                <div x-show="!isReady && !isError">
                    <div class="mwc-prog-row">
                        <span class="mwc-prog-phase" x-text="phaseLabel">{{ $phaseLabel }}</span>
                        <span class="mwc-prog-pct" x-text="percent + '%'">{{ $percent }}%</span>
                    </div>
                    <div class="mwc-prog-track" role="progressbar" aria-valuemin="0" aria-valuemax="100" :aria-valuenow="percent" aria-label="{{ __('Website setup progress') }}">
                        <div class="mwc-prog-fill" :style="'width: ' + percent + '%;'"></div>
                    </div>

                    <ol class="mwc-stages">
                        <template x-for="(stageRow, i) in stages" :key="i">
                            <li class="mwc-stage" :class="'is-' + stageRow.state">
                                <span class="mwc-stage-ic" aria-hidden="true">
                                    <template x-if="stageRow.state === 'done'">
                                        <svg width="12" height="12" viewBox="0 0 16 16" fill="none"><path d="M3.5 8.5l3 3 6-6.5" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                    </template>
                                    <template x-if="stageRow.state === 'current'">
                                        <svg class="mwc-spin" viewBox="0 0 24 24" fill="none"><path d="M12 3a9 9 0 109 9" stroke="currentColor" stroke-width="2.6" stroke-linecap="round"/></svg>
                                    </template>
                                </span>
                                <span x-text="stageRow.label"></span>
                            </li>
                        </template>
                    </ol>

                    <p class="mwc-build-leave" :class="slow ? 'mwc-build-slow' : ''">
                        {{ __('No need to wait here — your site keeps building if you leave, and it will be waiting in') }}
                        <a :href="projectsUrl" href="{{ route('saas.projects') }}">{{ __('My websites') }}</a>.
                    </p>
                </div>

                {{-- READY: auto-redirect into Live Edit + manual actions --}}
                <div x-show="isReady" style="display:none">
                    <p class="mwc-build-redirect" x-show="redirecting">
                        <svg class="mwc-spin" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 3a9 9 0 109 9" stroke="currentColor" stroke-width="2.6" stroke-linecap="round"/></svg>
                        {{ __('Opening the editor…') }}
                    </p>

                    <div class="mwc-build-actions">
                        <a class="mwc-cta mwc-cta-success mwc-cta-lg mwc-cta-block" :href="editHref()" href="#">
                            <svg width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M11.5 2.5l2 2L6 12l-3 1 1-3 7.5-7.5z" stroke="currentColor" stroke-width="1.4" stroke-linejoin="round"/></svg>
                            {{ __('Start editing my site') }}
                        </a>
                        <div class="mwc-build-actions-row">
                            <a class="mwc-cta mwc-cta-ghost" :href="publicUrl" target="_blank" rel="noopener">
                                <svg width="15" height="15" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M9 2.5h4.5V7M13 3L7.5 8.5M11 9.5V13A1.5 1.5 0 019.5 14.5h-6A1.5 1.5 0 012 13V7a1.5 1.5 0 011.5-1.5H7" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                {{ __('View site') }}
                            </a>
                            <a class="mwc-cta mwc-cta-ghost" :href="adminHref()" href="#">
                                <svg width="15" height="15" viewBox="0 0 16 16" fill="none" aria-hidden="true"><rect x="2.3" y="2.3" width="4.6" height="4.6" rx="1" stroke="currentColor" stroke-width="1.4"/><rect x="9.1" y="2.3" width="4.6" height="4.6" rx="1" stroke="currentColor" stroke-width="1.4"/><rect x="2.3" y="9.1" width="4.6" height="4.6" rx="1" stroke="currentColor" stroke-width="1.4"/><rect x="9.1" y="9.1" width="4.6" height="4.6" rx="1" stroke="currentColor" stroke-width="1.4"/></svg>
                                {{ __('Log in to admin') }}
                            </a>
                        </div>
                    </div>
                    <p class="mwc-build-leave">
                        <a :href="projectsUrl" href="{{ route('saas.projects') }}">{{ __('Go to My websites') }}</a>
                    </p>
                </div>

                {{-- ERROR: message + retry --}}
                <div x-show="isError" style="display:none">
                    <div class="mwc-notice is-err" style="text-align:left" role="alert" x-show="errorMessage" x-text="errorMessage"></div>
                    <div class="mwc-build-actions">
                        <button type="button" class="mwc-cta mwc-cta-primary mwc-cta-lg mwc-cta-block" x-on:click="retry()" :disabled="retrying">
                            <span x-show="!retrying">{{ __('Try again') }}</span>
                            <span x-show="retrying" style="display:none">{{ __('Retrying…') }}</span>
                        </button>
                        <a class="mwc-cta mwc-cta-ghost mwc-cta-block" :href="projectsUrl" href="{{ route('saas.projects') }}">{{ __('Go to My websites') }}</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <noscript>
        <div style="max-width:580px;margin:0 auto;text-align:center;padding:20px">
            {{ __('Your website is being created.') }}
            <a href="{{ route('saas.projects') }}">{{ __('Go to My websites') }}</a>
        </div>
    </noscript>

    @push('scripts')
    <script>
        function mwcBuild(seed) {
            return {
                streamUrl: seed.streamUrl,
                fallbackLiveEditUrl: seed.fallbackLiveEditUrl,
                fallbackAdminUrl: seed.fallbackAdminUrl,
                projectsUrl: seed.projectsUrl,
                status: seed.status || 'building',
                percent: seed.percent || 8,
                phaseLabel: seed.phaseLabel || '',
                stages: seed.stages || [],
                slow: !!seed.slow,
                siteName: seed.siteName || '',
                publicUrl: seed.publicUrl || '',
                liveEditUrl: seed.liveEditUrl || null,
                adminUrl: seed.adminUrl || null,
                aiPromptActive: /[?&]ai_build=/.test(seed.streamUrl || ''),
                es: null,
                redirecting: false,
                retrying: false,
                _retryT: 0,

                get isReady() { return this.status === 'active'; },
                get isError() { return this.status === 'error'; },

                editHref() { return this.liveEditUrl || this.fallbackLiveEditUrl; },
                adminHref() { return this.adminUrl || this.fallbackAdminUrl; },

                start() {
                    // If the site is somehow already active before the stream
                    // connects, still open the stream once to get FRESH SSO URLs.
                    this.connect();
                    window.addEventListener('beforeunload', () => this.close());
                },

                connect() {
                    this.close();
                    var url = this.streamUrl + (this._retryT ? (this.streamUrl.indexOf('?') >= 0 ? '&' : '?') + 't=' + this._retryT : '');
                    var es = new EventSource(url, { withCredentials: true });
                    this.es = es;

                    es.addEventListener('progress', (e) => this.applyProgress(this.parse(e)));

                    es.addEventListener('ready', (e) => {
                        var d = this.parse(e);
                        if (d && d.progress) this.applyProgress(d.progress);
                        if (d) {
                            if (d.liveEditUrl) this.liveEditUrl = d.liveEditUrl;
                            if (d.adminUrl) this.adminUrl = d.adminUrl;
                            if (d.publicUrl) this.publicUrl = d.publicUrl;
                            if (d.siteName) this.siteName = d.siteName;
                        }
                        this.status = 'active';
                        this.percent = 100;
                        this.close();
                        // Brief beat so the "Ready!" state is seen, then hand off.
                        this.redirecting = true;
                        setTimeout(() => { window.location.href = this.editHref(); }, 1200);
                    });

                    es.addEventListener('error', (e) => {
                        // Distinguish an app 'error' EVENT (has data) from a
                        // transport drop (EventSource auto-reconnects those).
                        var d = this.parse(e);
                        if (d && (d.message || d.progress)) {
                            if (d.progress) this.applyProgress(d.progress);
                            this.errorMessage = d.message || '';
                            this.status = 'error';
                            this.close();
                        }
                        // else: transport hiccup — let EventSource reconnect.
                    });

                    // 'timeout' => our server window closed; do NOT close the
                    // EventSource so the browser reconnects automatically.
                    es.addEventListener('timeout', () => {});
                },

                applyProgress(p) {
                    if (!p) return;
                    if (typeof p.percent === 'number') this.percent = p.percent;
                    if (p.phaseLabel) this.phaseLabel = p.phaseLabel;
                    if (Array.isArray(p.stages)) this.stages = p.stages;
                    if (typeof p.slow === 'boolean') this.slow = p.slow;
                    if (p.status && p.status !== 'active' && p.status !== 'error') this.status = p.status;
                },

                async retry() {
                    if (this.retrying) return;
                    this.retrying = true;
                    try {
                        // Re-fire provisioning server-side (Livewire keeps CSRF).
                        if (this.$wire && this.$wire.retry) { await this.$wire.retry(); }
                    } catch (err) { /* fall through — reconnect anyway */ }
                    this.errorMessage = '';
                    this.status = 'building';
                    this.percent = 8;
                    this._retryT = Math.floor(Date.now() / 1000);
                    this.retrying = false;
                    this.connect();
                },

                parse(e) {
                    try { return e && e.data ? JSON.parse(e.data) : null; } catch (_) { return null; }
                },

                close() {
                    if (this.es) { try { this.es.close(); } catch (_) {} this.es = null; }
                },

                errorMessage: '',
            };
        }
    </script>
    @endpush
</div>
