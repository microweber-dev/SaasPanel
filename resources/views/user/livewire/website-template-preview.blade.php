@if(!$template)
<h2>Template not set for preview</h2>
@else

<div>

    <div class="row justify-content-center">

        <div class="col-xl-7 col-12 text-center background-image-wrapper order-xl-1 order-2">
            <div class="mw-templates-imgs-holder col-xl-11 col-12">
                <img width="100%" class="js-templates-popup-top-line d-block" alt="screnshtot" src="<?php print site_url('userfiles/modules/panel/img/js-templates-popup-top-line.png'); ?>" />





                <img width="100%" @if(!empty($template['screenshot_large'])) onload="this.src='{{$template['screenshot_large']}}'"  @endif alt="screenshot" src="{{$template['screenshot']}}" id="screenshot-{{$template['id']}}" />

{{--                <iframe src="{{$template['demo_url']}}" style="border:0px;width:100%;height: calc(100vh - 100px);">--}}

{{--                </iframe>--}}

            </div>
        </div>

        <div class="col-xl-3 mb-xl-0 mb-5 position-relative order-xl-2 order-1 " style="margin-top: 25px;">
            <div class="mw-templates-popup-right-column">

                <div class="d-flex">

                    <button wire:click="previous" class=" me-1 templates-action-buttons" type="button">
                        <img height="100%" width="48px" alt="arrow" src="<?php print site_url('userfiles/modules/panel/img/js-templates-popup-modal-left.svg'); ?>" />
                    </button>

                    <button wire:click="next" class=" ps-1 templates-action-buttons" type="button">
                        <img height="100%" width="48px" alt="arrow" src="<?php print site_url('userfiles/modules/panel/img/js-templates-popup-modal-right.svg'); ?>" />
                    </button>

                    <button type="button" class="ms-auto templates-action-buttons" id="js-preview-template-modal-close">
                        <img height="100%" width="48px" alt="screenshot" src="<?php print site_url('userfiles/modules/panel/img/js-templates-popup-modal-close.svg'); ?>" />
                    </button>

                </div>


                <div class="template-information ms-auto">
                    <h3>
                        {{ ucfirst($template['name']) }}
                    </h3>

                    <p> </p>

                    <button wire:click="selectTemplate('{{$template['id']}}')" class="btn btn-primary">

                        <div wire:loading wire:target="selectTemplate('{{$template['id']}}')">
                            <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                        </div>

                        @if($websiteId)
                            Start with this template
                        @else
                            CREATE WEBSITE
                        @endif

                    </button>

                    <p>Templates don't limit your creativity. Pick one as a starting point and change it the way you
                        want using blocks from the library.</p>

                    <a class="js-templates-popup-view" href="{{route('public.templates.iframe-preview', $template['id'])}}" target="_new">
                        <img src="<?php print site_url('userfiles/modules/panel/img/js-templates-popup-view.png'); ?>" alt="">
                        VIEW DEMO IN NEW TAB
                    </a>

                </div>
            </div>
            <div>

            </div>

        </div>
    </div>
</div>
@endif
