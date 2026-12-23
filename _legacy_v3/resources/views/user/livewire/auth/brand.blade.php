<div style="text-align:center;padding:25px">
    @php
        $logo = get_option('logo', 'website');
    @endphp

    @if($logo)
        <a href="<?php print site_url() ?>">
            <img src="{{ $logo }}" alt="logo" height="34px" />
        </a>
    @else
        <a href="<?php print site_url() ?>" id="projects-logo" class="mw-logo-svg">{{get_option('brand_name', 'panel')}}.com</a>
    @endif

</div>
