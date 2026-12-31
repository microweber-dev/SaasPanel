{{--
    Context for a visitor who picked a template on /create and was sent to
    sign-up / sign-in on the way: confirms the choice is remembered and what
    happens right after authenticating. Renders nothing outside that flow.
--}}
@php
    $pickedKey = (string) session('saas_start_template', '');
    $pickedMeta = $pickedKey !== '' ? (\Modules\SaasPanel\Support\TemplateCatalog::all()[$pickedKey] ?? null) : null;
    $pickedThumb = $pickedMeta ? \Modules\SaasPanel\Support\TemplateCatalog::thumbUrl($pickedKey) : null;
@endphp
@if ($pickedMeta)
    <style>
        .mwc-pickedctx {
            display: flex; align-items: center; gap: 12px; margin: 0 0 22px; padding: 10px 12px;
            background: #e7f1ff; border: 1px solid #cfe2ff; border-radius: 12px; text-align: left;
        }
        .mwc-pickedctx-thumb { width: 64px; height: 42px; flex: none; border-radius: 7px; overflow: hidden; background: #fff; border: 1px solid #cfe2ff; }
        .mwc-pickedctx-thumb img { width: 100%; height: 100%; object-fit: cover; object-position: top center; display: block; }
        .mwc-pickedctx-txt { flex: 1; min-width: 0; font-size: 13.5px; line-height: 1.4; color: #3d4a63; }
        .mwc-pickedctx-txt strong { display: block; font-size: 14.5px; color: #141019; }
        .mwc-pickedctx a { flex: none; font-size: 13.5px; font-weight: 600; color: #0d6efd; min-height: 44px; display: inline-flex; align-items: center; padding: 0 6px; }
    </style>
    <div class="mwc-pickedctx">
        @if ($pickedThumb)
            <span class="mwc-pickedctx-thumb"><img src="{{ $pickedThumb }}" alt=""></span>
        @endif
        <span class="mwc-pickedctx-txt">
            <strong>{{ __(':name template selected', ['name' => $pickedMeta['label']]) }}</strong>
            {{ $next ?? __('Create your free account and we will set up your website next.') }}
        </span>
        <a href="{{ route('saas.create.gallery') }}">{{ __('Change') }}</a>
    </div>
@endif
