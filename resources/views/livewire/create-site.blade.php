@push('styles')
<style>
    .mwc-create { max-width: 1000px; margin: 0 auto; }
    .mwc-create > .mwc-steps { margin-bottom: 30px; }
    .mwc-create-head { margin: 0 0 24px; }
    .mwc-create-head h1 { margin: 0 0 8px; font-size: clamp(26px, 4vw, 34px); font-weight: 800; letter-spacing: -0.03em; text-wrap: balance; }
    .mwc-create-head p { margin: 0; font-size: 16px; line-height: 1.5; color: var(--mwc-muted); max-width: 600px; text-wrap: pretty; }

    .mwc-create-cols { display: grid; grid-template-columns: minmax(0, 1fr) 340px; gap: 24px; align-items: start; }

    .mwc-card2 {
        background: #fff; border: 1px solid var(--mwc-line); border-radius: 18px;
        box-shadow: var(--mwc-card-shadow); padding: 26px;
    }

    /* ---- Chosen template (side panel on desktop, compact row on mobile) ---- */
    .mwc-picked { position: sticky; top: 88px; padding: 0; overflow: hidden; }
    .mwc-picked-thumb {
        aspect-ratio: 16 / 10; width: 100%; overflow: hidden; display: block;
        background: linear-gradient(135deg, var(--mwc-purple), var(--mwc-pink)); border-bottom: 1px solid var(--mwc-line);
    }
    .mwc-picked-thumb img { width: 100%; height: 100%; object-fit: cover; object-position: top center; display: block; }
    .mwc-picked-body { padding: 18px 20px 6px; }
    .mwc-picked-kicker { font-size: 12px; font-weight: 700; letter-spacing: .06em; text-transform: uppercase; color: var(--mwc-muted); margin-bottom: 4px; }
    .mwc-picked-row { display: flex; align-items: center; justify-content: space-between; gap: 10px; }
    .mwc-picked-body h2 { margin: 0; font-size: 19px; font-weight: 800; letter-spacing: -0.02em; }
    .mwc-picked-desc { margin: 6px 0 0; font-size: 14px; line-height: 1.5; color: var(--mwc-muted); }
    .mwc-picked-change {
        font-weight: 600; font-size: 14px; color: var(--mwc-primary); flex: none;
        min-height: 44px; display: inline-flex; align-items: center; padding: 0 4px; white-space: nowrap;
    }
    .mwc-picked-change:hover { text-decoration: underline; }
    .mwc-gets { list-style: none; margin: 0; padding: 12px 20px 20px; display: grid; gap: 9px; border-top: 1px solid var(--mwc-line); margin-top: 12px; }
    .mwc-gets li { display: flex; gap: 9px; align-items: flex-start; font-size: 14px; line-height: 1.45; color: var(--mwc-ink); }
    .mwc-gets svg { flex: none; margin-top: 2px; color: var(--mwc-success); }

    /* ---- Form fields ---- */
    .mwc-field { margin-bottom: 22px; }
    .mwc-label { display: block; font-weight: 700; font-size: 14.5px; margin-bottom: 7px; }
    .mwc-opt { color: var(--mwc-muted); font-weight: 500; }
    .mwc-input, .mwc-textarea {
        width: 100%; min-height: 48px; padding: 0 15px; border: 1px solid var(--mwc-field-line);
        border-radius: 12px; background: #fff; font-family: inherit; font-size: 16px; color: var(--mwc-ink);
        transition: border-color .15s ease, box-shadow .15s ease;
    }
    .mwc-textarea { padding: 13px 15px; min-height: 96px; line-height: 1.5; resize: vertical; display: block; }
    .mwc-input:focus, .mwc-textarea:focus {
        outline: none; border-color: var(--mwc-primary); box-shadow: 0 0 0 3px rgba(13,110,253,.16);
    }
    .mwc-addr { display: flex; align-items: stretch; border: 1px solid var(--mwc-field-line); border-radius: 12px; overflow: hidden; background: #fff; }
    .mwc-addr:focus-within { border-color: var(--mwc-primary); box-shadow: 0 0 0 3px rgba(13,110,253,.16); }
    .mwc-addr.is-bad { border-color: var(--mwc-danger); }
    .mwc-addr input {
        flex: 1; min-width: 0; min-height: 48px; padding: 0 4px 0 15px; border: 0; outline: none;
        font-family: inherit; font-size: 16px; color: var(--mwc-ink); text-transform: lowercase; background: transparent;
    }
    .mwc-addr-suffix {
        display: flex; align-items: center; padding: 0 14px; background: var(--mwc-bg);
        border-left: 1px solid var(--mwc-field-line); color: var(--mwc-muted); font-size: 14.5px; font-weight: 600; white-space: nowrap;
    }
    .mwc-help { margin: 7px 0 0; font-size: 13px; color: var(--mwc-muted); line-height: 1.5; }
    .mwc-help.is-ok { color: var(--mwc-success); font-weight: 600; display: flex; align-items: center; gap: 6px; flex-wrap: wrap; }
    .mwc-help.is-ok span { color: var(--mwc-muted); font-weight: 500; overflow-wrap: anywhere; }
    .mwc-err { margin: 7px 0 0; font-size: 13px; font-weight: 600; color: var(--mwc-danger); }

    /* ---- Plan ---- */
    .mwc-plans { display: grid; grid-template-columns: repeat(auto-fit, minmax(190px, 1fr)); gap: 10px; }
    .mwc-plan { position: relative; display: block; cursor: pointer; }
    .mwc-plan input { position: absolute; opacity: 0; inset: 0; width: 100%; height: 100%; margin: 0; cursor: pointer; }
    .mwc-plan-box {
        display: block; height: 100%; min-height: 76px; padding: 13px 15px; border: 1.5px solid var(--mwc-field-line); border-radius: 12px; background: #fff;
        transition: border-color .15s ease, box-shadow .15s ease, background .15s ease;
    }
    .mwc-plan:hover .mwc-plan-box { border-color: var(--mwc-primary); }
    .mwc-plan input:checked + .mwc-plan-box { border-color: var(--mwc-primary); background: var(--mwc-primary-soft); box-shadow: 0 0 0 1px var(--mwc-primary); }
    .mwc-plan input:focus-visible + .mwc-plan-box { outline: 3px solid rgba(13,110,253,.35); outline-offset: 2px; }
    .mwc-plan-top { display: flex; align-items: baseline; justify-content: space-between; gap: 8px; }
    .mwc-plan-name { font-size: 15px; font-weight: 700; }
    .mwc-plan-price { font-size: 15px; font-weight: 800; white-space: nowrap; }
    .mwc-plan-price small { font-size: 12px; font-weight: 600; color: var(--mwc-muted); }
    .mwc-plan-note { display: block; margin-top: 4px; font-size: 13px; line-height: 1.4; color: var(--mwc-muted); }
    .mwc-plan-free {
        display: flex; align-items: center; gap: 10px; padding: 12px 14px; border-radius: 12px;
        background: var(--mwc-success-soft); color: var(--mwc-success); font-size: 14px; font-weight: 600; line-height: 1.4;
    }
    .mwc-plan-free svg { flex: none; }

    /* ---- Submit ---- */
    .mwc-actions { display: flex; align-items: center; gap: 8px 16px; flex-wrap: wrap; padding-top: 4px; }
    .mwc-actions-note { font-size: 13.5px; color: var(--mwc-muted); }
    .mwc-cancel { font-weight: 600; font-size: 14.5px; color: var(--mwc-muted); min-height: 44px; display: inline-flex; align-items: center; padding: 0 8px; margin-left: auto; }
    .mwc-cancel:hover { color: var(--mwc-ink); }
    .mwc-spin { animation: mwc-rot .9s linear infinite; }
    @keyframes mwc-rot { to { transform: rotate(360deg); } }

    @media (max-width: 860px) {
        .mwc-create-cols { grid-template-columns: minmax(0, 1fr); gap: 16px; }
        /* Template first, as a compact row; the "what you get" list drops below the form. */
        .mwc-create-side { display: contents; }
        .mwc-picked { position: static; order: -1; display: flex; align-items: center; gap: 14px; padding: 12px; }
        .mwc-picked-thumb { width: 96px; flex: none; border-radius: 10px; border: 1px solid var(--mwc-line); }
        .mwc-picked-body { padding: 0; flex: 1; min-width: 0; }
        .mwc-picked-desc { display: none; }
        .mwc-picked-body h2 { font-size: 16.5px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .mwc-gets { display: none; }
    }
    @media (max-width: 560px) {
        .mwc-create > .mwc-steps { margin-bottom: 22px; }
        .mwc-card2 { padding: 20px 18px; }
        .mwc-create-head p { font-size: 15px; }
        .mwc-actions .mwc-cta { width: 100%; }
        .mwc-actions-note { width: 100%; text-align: center; }
        .mwc-cancel { margin: 0 auto; }
        .mwc-addr-suffix { padding: 0 10px; font-size: 13px; }
    }
</style>
@endpush

<div class="mwc-create">
    @include('saaspanel::partials.flow-steps', ['current' => 2])

    <div class="mwc-create-head">
        @if ($focusAi)
            <h1>{{ __('Describe your website') }}</h1>
            <p>{{ __('Tell the AI assistant what you need. We create your site, open the editor and it builds the pages for you.') }}</p>
        @else
            <h1>{{ __('Name your website') }}</h1>
            <p>{{ __('Everything is filled in for you — change the name if you like, then create your site. You can rename it or connect your own domain any time.') }}</p>
        @endif
    </div>

    @if (session('mwc_error'))
        <div class="mwc-notice is-err" role="alert">{{ session('mwc_error') }}</div>
    @endif

    <div class="mwc-create-cols">
        {{-- The busy-state latch lives on the FORM's submit event, NOT the
             button's click. Binding `:disabled` to a flag flipped on *click*
             disables the submit button synchronously BEFORE the native submit
             event fires — and a disabled submit button never submits, so
             `create` never ran and the page hung on "Redirecting…". Flipping the
             flag on `submit` disables the button only AFTER the submit has
             dispatched (Livewire's wire:submit + this listener both fire on the
             same event), so the first submit goes through and double-submits are
             still blocked. --}}
        <form wire:submit.prevent="create" class="mwc-card2" novalidate
              x-data="{ submitted: false }"
              x-on:submit="submitted = true"
              x-on:create-failed.window="submitted = false">
            @if ($focusAi)
                @include('saaspanel::livewire.partials.create-site-ai')
            @endif

            <div class="mwc-field">
                <label class="mwc-label" for="mwc-name">{{ __('Website name') }}</label>
                <input type="text" id="mwc-name" class="mwc-input" wire:model.live.debounce.400ms="name"
                       placeholder="{{ __('e.g. Bella Pizza') }}" maxlength="191" autocomplete="off"
                       @unless ($focusAi) autofocus onfocus="this.select()" @endunless>
            </div>

            {{-- When a ready prepared-pool site will be handed out, it keeps its
                 OWN pre-built address, so the typed web address is ignored — hide
                 the picker and explain instead. task-2027-01-02. --}}
            @if ($this->usingPreparedSite())
                <div class="mwc-field">
                    <label class="mwc-label">{{ __('Web address') }}</label>
                    <p class="mwc-help is-ok">
                        <svg width="15" height="15" viewBox="0 0 16 16" fill="none" aria-hidden="true"><circle cx="8" cy="8" r="7" fill="currentColor" opacity=".16"/><path d="M4.8 8.3l2.1 2.1 4.3-4.6" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        {{ __('A free address is ready and will be assigned instantly') }}
                        <span>· {{ __('HTTPS included — connect your own domain any time') }}</span>
                    </p>
                </div>
            @else
            <div class="mwc-field">
                <label class="mwc-label" for="mwc-addr">{{ __('Web address') }}</label>
                <div class="mwc-addr @error('subdomain') is-bad @enderror">
                    <input type="text" id="mwc-addr" wire:model.live.blur="subdomain"
                           placeholder="{{ __('my-site') }}" maxlength="63" autocomplete="off" inputmode="url"
                           autocapitalize="none" spellcheck="false" aria-describedby="mwc-addr-help"
                           @error('subdomain') aria-invalid="true" @enderror>
                    <span class="mwc-addr-suffix">.{{ $baseDomain }}</span>
                </div>
                <div id="mwc-addr-help" aria-live="polite">
                    @error('subdomain')
                        <p class="mwc-err">{{ $message }}</p>
                    @else
                        @if ($addressAvailable && $subdomain !== '')
                            <p class="mwc-help is-ok">
                                <svg width="15" height="15" viewBox="0 0 16 16" fill="none" aria-hidden="true"><circle cx="8" cy="8" r="7" fill="currentColor" opacity=".16"/><path d="M4.8 8.3l2.1 2.1 4.3-4.6" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                {{ __('Available') }}
                                <span>· {{ __('free address, HTTPS included') }}</span>
                            </p>
                        @else
                            <p class="mwc-help">{{ __('Lowercase letters, numbers and dashes. This is your free address — add your own domain later.') }}</p>
                        @endif
                    @enderror
                </div>
            </div>
            @endif

            <div class="mwc-field">
                @if (count($planCards) > 1)
                    <span class="mwc-label" id="mwc-plan-label">{{ __('Plan') }}</span>
                    <div class="mwc-plans" role="radiogroup" aria-labelledby="mwc-plan-label">
                        @foreach ($planCards as $card)
                            <label class="mwc-plan">
                                <input type="radio" name="mwc-plan" value="{{ $card['key'] }}" wire:model.live="plan">
                                <span class="mwc-plan-box">
                                    <span class="mwc-plan-top">
                                        <span class="mwc-plan-name">{{ $card['name'] }}</span>
                                        <span class="mwc-plan-price">{{ $card['price'] }} @if ($card['period'])<small>{{ $card['period'] }}</small>@endif</span>
                                    </span>
                                    <span class="mwc-plan-note">{{ $card['note'] }}</span>
                                </span>
                            </label>
                        @endforeach
                    </div>
                    @error('plan') <p class="mwc-err">{{ $message }}</p> @enderror
                @else
                    <div class="mwc-plan-free">
                        <svg width="18" height="18" viewBox="0 0 16 16" fill="none" aria-hidden="true"><circle cx="8" cy="8" r="7" fill="currentColor" opacity=".16"/><path d="M4.8 8.3l2.1 2.1 4.3-4.6" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        <span>{{ __('Your website is free to create — no credit card needed.') }}</span>
                    </div>
                @endif
            </div>

            @unless ($focusAi)
                @include('saaspanel::livewire.partials.create-site-ai')
            @endunless

            <div class="mwc-actions">
                {{-- `submitted` latches on click so the busy state survives the fast claim
                     (provisioning is deferred to after-response now, so `create` returns in
                     ~50ms). Phase 1 = "Creating…" while the Livewire request is in flight;
                     phase 2 = "Redirecting…" once it returns a redirect and the browser is
                     navigating to the build-progress screen — so the button never reverts to
                     its idle label mid-redirect. --}}
                {{-- `:disabled="submitted"` keeps the button inert from the first click
                     THROUGH the redirect — `wire:loading` alone clears the instant the
                     ~50ms `create` request returns (provisioning is deferred to
                     after-response), re-enabling the button during the navigation window
                     so it could be clicked a second time → a duplicate site. The server
                     dispatches `create-failed` on a validation error so the button
                     re-enables for a retry (no redirect happens in that case). --}}
                <button type="submit" class="mwc-cta mwc-cta-primary mwc-cta-lg"
                        x-bind:disabled="submitted"
                        wire:loading.attr="disabled" wire:target="create">
                    {{-- idle --}}
                    <span x-show="!submitted" wire:loading.remove wire:target="create">
                        {{ $plan === 'free' ? __('Create my website') : __('Continue to checkout') }}
                    </span>
                    <svg x-show="!submitted" wire:loading.remove wire:target="create" width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M3 8h10M9 4l4 4-4 4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    {{-- busy spinner (creating or redirecting) --}}
                    <svg x-show="submitted" x-cloak class="mwc-spin" width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 3a9 9 0 109 9" stroke="currentColor" stroke-width="2.6" stroke-linecap="round"/></svg>
                    {{-- phase 1: request in flight --}}
                    <span x-show="submitted" x-cloak wire:loading wire:target="create">{{ __('Creating your website…') }}</span>
                    {{-- phase 2: request returned a redirect, navigating to the build screen --}}
                    <span x-show="submitted" x-cloak wire:loading.remove wire:target="create">{{ __('Redirecting…') }}</span>
                </button>
                <span class="mwc-actions-note" wire:loading.remove wire:target="create">{{ __('Ready in about a minute') }}</span>
                <a class="mwc-cancel" href="{{ route('saas.projects') }}">{{ __('Cancel') }}</a>
            </div>
        </form>

        <aside class="mwc-create-side" aria-label="{{ __('Your template') }}">
            <div class="mwc-card2 mwc-picked">
                <div class="mwc-picked-thumb">
                    @if ($templatePreview)
                        <img src="{{ $templatePreview }}" alt="">
                    @endif
                </div>
                <div class="mwc-picked-body">
                    <div class="mwc-picked-kicker">{{ __('Your template') }}</div>
                    <div class="mwc-picked-row">
                        <h2>{{ $templateLabel }}</h2>
                        <a class="mwc-picked-change" href="{{ route('saas.create.gallery') }}">{{ __('Change') }}</a>
                    </div>
                    @if ($templateDescription)
                        <p class="mwc-picked-desc">{{ $templateDescription }}</p>
                    @endif
                </div>
                <ul class="mwc-gets">
                    @foreach ([
                        __('Ready-made pages and sample content'),
                        __('Drag & drop editor with a built-in AI assistant'),
                        __('Free web address with HTTPS'),
                        __('Connect your own domain any time'),
                    ] as $get)
                        <li>
                            <svg width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M3.5 8.5l3 3 6-6.5" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            {{ $get }}
                        </li>
                    @endforeach
                </ul>
            </div>
        </aside>
    </div>
</div>
