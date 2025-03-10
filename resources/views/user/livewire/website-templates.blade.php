<div>

    <script>
        function freezeAllTemplates(templateId) {

            $('body').css('pointer-events', 'none');
            $('.js-template-box').css('opacity', '0.3');
            $('.js-template-box').css('pointer-events', 'none');

            $('.start-with-this-template').attr('disabled', 'disabled');

            if (templateId) {

                $('.js-template-box-' + templateId).css('opacity', '1');
                $('.js-template-box-' + templateId).css('pointer-events', 'none');
                $('.js-template-box-' + templateId + ' .start-with-this-template').removeAttr('disabled');

                $('.js-template-screenshot').css('pointer-events', 'none');

                let buttonsHtml =
                    '<div class="d-flex">' +
                    '<button type="button" class="btn mt-3 btn-primary w-100 start-with-this-template">' +
                    '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Installing... ' +
                    '</button>' +
                    '</div>';

                $('.js-template-box-' + templateId).find('.js-template-buttons').html(buttonsHtml);

                $( "#js-website-create-modal-loading" ).dialog({
                    modal: true,
                    height: 300,
                    width: 900,
                    create: function() {
                        $(".ui-dialog").find(".ui-dialog-titlebar").css({
                           'display': 'none'
                        });
                    }

                });


                // setTimeout(() => {
                //     if (typeof gtag !== 'undefined') {
                //         gtag('event', 'conversion', {'send_to': 'AW-11084281555/mCR6COCjkpEYENPtsqUp'});
                //     }
                // }, 500);

            }
        }
        var toggleSearchBarTimeout = null;
        function toggleSearchBar() {
            var bar = document.querySelector('.categories-search-bar');
            document.body.classList.toggle('search-bar-active');
            clearTimeout(toggleSearchBarTimeout);
            toggleSearchBarTimeout = setTimeout(function (){
                if(document.body.classList.contains('search-bar-active')) {
                    bar.querySelector('input').focus()
                }
            }, 300);
        }
        window.addEventListener('redirectToWebsite', data => {
            freezeAllTemplates(data.detail.templateId);
            window.location.href = data.detail.url;
        });
        $(document).ready(function() {
            $('.js-preview-template').click(function () {

                Livewire.emit("userWebsiteTemplatePreview", {
                    templateId: $(this).data('template-id'),
                    websiteId: '{{ $this->websiteId}}'
                });

                Livewire.on('userWebsiteTemplatePreviewLoaded', function() {
                    $('#js-preview-template-modal').fadeIn();
                    $('body').addClass('mw-preview-template-modal-open');
                });

            });
            $('#js-preview-template-modal-close').click(function () {
                $('#js-preview-template-modal').fadeOut();
                $('body').removeClass('mw-preview-template-modal-open')
            });
        });
    </script>


<div id="js-preview-template-modal">
    @livewire('panel::user-website-template-preview')
</div>

<div class="mw-process-templates" style=" margin-bottom: 0px; min-height: calc(100vh - 394px);">

    <div class="container-fluid px-xl-5 px-lg-3">
        <div class="row">
            @if($this->websiteId)
            <h6 class="mw-templates-header text-center">Select template for your Website</h6>
            <p class="mw-templates-text text-center">Choose template and customize it to fit your <br> style and ideas</p>
            @else

            <h5 class="mw-templates-header font-weight-bold text-center">Create а New Site</h5>
            <p class="mw-templates-text text-center">

            </p>

    {{--                <p class="mw-templates-text text-center">Choose a sutable template and customize it to fit your <br> style and ideas</p>--}}
            @endif

            @if(!empty($keywords))
            <div class="mw-process-categories-wrapper row">
                <div class="d-flex flex-wrap justify-content-center align-items-center">
                    <button type="button" wire:click="selectKeyword('all')" class="@if(empty($this->keyword)) active @endif mw-process-categories-icons">
                        <div wire:loading wire:target="selectKeyword('all')">
                            <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                        </div>  All
                    </button>
                    @foreach($keywords as $keyword)
                    <button type="button" wire:click="selectKeyword('{{$keyword}}')" class="@if(empty($this->keyword)) active @endif @if($keyword == $this->keyword) active @endif col-lg">
                        <div wire:loading wire:target="selectKeyword('{{$keyword}}')">
                            <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                        </div>
                        {{$keyword}}
                    </button>
                    @endforeach
                    <button type="button" onclick="toggleSearchBar()" class="mw-process-template-magnify mw-process-categories-icons d-flex justify-content-center align-items-center">
                        <img src="{{modules_url()}}panel/img/mw-template-preview-magnify.png" alt="templates-icon">
                    </button>


                </div>
                <div class="categories-search-bar">
                    <input type="text" wire:model="keyword" class="form-control mw-process-search-input" placeholder="Search" />
                </div>
            </div>
            @endif


        </div>


        <div class="row" id="js-tempaltes-time-{{time() . rand(111,999)}}">

            @forelse ($templates as $template)
            <div class="col-xl-4 col-md-6 col-12 js-template-box js-template-box-{{$template['id']}}">

                <div class="mw-process-template-img-wrapper">
                    <div class="card">
                        @if(isset($template['screenshot']))
                        <div data-template-id="{{$template['id']}}" class=" mt-0 card-img-wrapper background-image-holder position-relative js-template-screenshot js-preview-template"
                             style="border-radius: 0; background-image: url('<?php print $template['screenshot_large']; ?>')">
                        </div>
                        @endif
                        <div class="card-body">
                            @if(isset($template['name']))
                            <h6 class="mw-process-templates-title">{{$template['name']}}</h6>
                            @endif
                            <p class="card-text">
                                {{$template['categories']}}
                            </p>
                            <div class="js-template-buttons d-flex align-items-center ">
                                @if($this->websiteId)
                                    <div class="d-flex">
                                        <button type="button" class="btn mt-3 btn-primary w-100 start-with-this-template" onclick="freezeAllTemplates('{{$template['id']}}')" wire:click="selectTemplateForWebsite('{{$template['id']}}')">
                                            <div wire:loading wire:target="selectTemplateForWebsite('{{$template['id']}}')">
                                                <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                                            </div>
                                            Start with this template
                                        </button>
                                    </div>
                                @else
                                    <button type="button" onclick='Livewire.emit("openModal", "panel::user-website-create", {{ json_encode(["templateId" => $template['id']]) }})' class="btn mt-3 btn-primary start-with-this-template">
                                        Create
                                    </button>

                                    <button class="btn ms-1 mt-3 btn-primary  preview-template-btn" type="button">
                                        <a class="" style="text-decoration: none; color: unset;" href="{{route('public.templates.iframe-preview', $template['id'])}}" target="_blank">
                                            Preview
                                        </a>
                                    </button>

                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @empty
                <div class="no-results-message">
                    <p>Your search did not match any templates</p>
                </div>
            @endforelse
        </div>

    </div>

</div>
</div>



<div wire:ignore class="modal-dialog modal-fullscreen-sm-down"  id="js-website-create-modal-loading" style="display:none;">

    <div class="modal-body">



        <div class="text-center">



            <div class="mt-2">
                 <div>
                     <h4>
                         <span class="loading-ellipsis">Just a moment, we are building your website </span>


                          </h4>
<div>
                      <div class="lds-ellipsis"><div></div><div></div><div></div><div></div></div>
</div>
{{--                     <video width="600" autoplay="1" muted="1" loop="1" playsinline="" controls="0"  id="video-liveedit">--}}
{{--                         <source src="https://microweber.com/userfiles/templates/microweber_com/home/liveedit.mp4" type="video/mp4">--}}
{{--                     </video>--}}


                 </div>
            </div>

        </div>

    </div>
</div>
