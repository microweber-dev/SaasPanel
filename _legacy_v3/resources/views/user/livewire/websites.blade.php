
<div class="position-relative">

    {{--<div class="maintenance-mode">
       <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto d-flex align-items-center justify-content-center text-center flex-wrap">
                <h3> Maintenance Alert</h3>

                <p class="text-white ">
                    Our system is currently undergoing scheduled maintenance to improve performance and enhance your experience. During this time, some features may be temporarily unavailable. We apologize for any inconvenience and appreciate your patience.
                    <br>
                    Thank you for your understanding! We’ll be back soon.
                </p>
            </div>
        </div>
       </div>
    </div>--}}

    <div class="mw-saas-my-websites">

        <style>

            .maintenance-mode {
                padding: 20px;
                position: absolute;
                top: 0;
                /* left: 0; */
                width: 100%;
                height: auto;
                background: #ff5656;
                z-index: 9999;
                align-items: center;
                justify-content: center;
                color: white;
            }


            .header-free-trial-line {
                display: flex;
                align-items: center;
                justify-content: center;
                width: 100%;
                background: #0373f1;
                border-color: #0373f1;
                border-radius: 0;
                color: #ffffff;
                height: 60px;
            }

            .header-free-trial-line a {
                color: #ffffff;
                text-decoration: underline !important;
                margin-left: 10px;
            }

            @media (max-width: 992px) {
                .header-free-trial-line span, a {
                    font-size: 12px;
                    width: 100%;
                }
            }
        </style>



        @if($templateId)
            <script>
                $(document).ready(function() {
                    Livewire.emit("openModal", "panel::user-website-create", {
                        templateId: {{$templateId}}
                    });
                });
            </script>
        @endif


        <div class="container">
            <div class="row">

                <div class="col-xl-12 mx-auto">
                    <div class="d-flex flex-wrap justify-content-between align-items-center">
                        <p style="color: #535353; font-weight: 200;" class="my-5 justify-content-start">My Websites</p>

                        <button class="btn btn-secondary d-flex align-items-center" onclick='Livewire.emit("openModal", "panel::user-website-create")'>
                            Start new site
                        </button>

                    </div>

                    <div class="row">

                        @foreach ($websites as $website)

                        <div class="col-md-6 my-3" id="website-{{$website['id']}}">
                            <div class="card">
                                <div class="card-body px-0 position-relative">

                                    <div class="btn-group dropend on-hover-setting text-center">
                                        <button type="button" class="btn btn-dark dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                                            <svg xmlns="http://www.w3.org/2000/svg" height="24" viewBox="0 -960 960 960" width="24"><path d="m370-80-16-128q-13-5-24.5-12T307-235l-119 50L78-375l103-78q-1-7-1-13.5v-27q0-6.5 1-13.5L78-585l110-190 119 50q11-8 23-15t24-12l16-128h220l16 128q13 5 24.5 12t22.5 15l119-50 110 190-103 78q1 7 1 13.5v27q0 6.5-2 13.5l103 78-110 190-118-50q-11 8-23 15t-24 12L590-80H370Zm70-80h79l14-106q31-8 57.5-23.5T639-327l99 41 39-68-86-65q5-14 7-29.5t2-31.5q0-16-2-31.5t-7-29.5l86-65-39-68-99 42q-22-23-48.5-38.5T533-694l-13-106h-79l-14 106q-31 8-57.5 23.5T321-633l-99-41-39 68 86 64q-5 15-7 30t-2 32q0 16 2 31t7 30l-86 65 39 68 99-42q22 23 48.5 38.5T427-266l13 106Zm42-180q58 0 99-41t41-99q0-58-41-99t-99-41q-59 0-99.5 41T342-480q0 58 40.5 99t99.5 41Zm-2-140Z"/></svg>
                                        </button>
                                        <ul class="dropdown-menu">

                                            @if($website['is_template_installed'])

                                            <li class="dropdown-item px-0">
                                                <a class="px-3 d-flex" href="https://{{$website['domain']}}" target="_blank">View Website</a>
                                            </li>

                                            <li class="dropdown-item px-0">
                                                <a class="px-3 d-flex" href="{{get_user_website_edit_url($website['id'])}}" target="_blank">
                                                    Edit website
                                                </a>
                                            </li>


                                            @if($website['is_published'] !== 'Published')
                                                <li class="dropdown-item px-0">
                                                    <a class="px-3 d-flex" href="#" onclick='Livewire.emit("openModal", "panel::user-website-unpublished-preview", {{ json_encode(["websiteId" => $website->id]) }})'>
                                                        Unpublished Preview
                                                    </a>
                                                </li>
                                            @endif

                                            <li class="dropdown-item px-0">
                                                <a class="px-3 d-flex" href="{{get_user_website_settings_url($website['id'])}}" target="_blank">
                                                    Website settings
                                                </a>
                                            </li>

                                            <?php if(user_can_use_ai_assistant()): ?>
                                             <li class="dropdown-item px-0" onclick='Livewire.emit("openModal", "panel::user-website-setup-with-ai-assistant", {{ json_encode(["websiteId" => $website->id]) }})'>
                                                    <a class="px-3 d-flex" href="#">
                                                        Ai Assistant
                                                    </a>
                                             </li>
                                            <?php endif; ?>


                                            <li class="dropdown-item px-0" onclick='Livewire.emit("openModal", "panel::user-website-rename", {{ json_encode(["websiteId" => $website->id]) }})'>
                                                <a class="px-3 d-flex" href="#">
                                                    Rename project
                                                </a>
                                            </li>
                                            <li class="dropdown-item px-0">
                                                <a class="px-3 d-flex" href="#" onclick='Livewire.emit("openModal", "panel::user-website-change-domain", {{ json_encode(["websiteId" => $website->id]) }})'>
                                                    Change domain
                                                </a>
                                            </li>
                                            @if($website['domain_type'] === 'custom')
                                                <li class="dropdown-item px-0">
                                                    <a class="px-3 d-flex" href="#" onclick='Livewire.emit("openModal", "panel::user-website-ssl-settings", {{ json_encode(["websiteId" => $website->id]) }})'>
                                                        SSL Settings
                                                    </a>
                                                </li>
                                            @endif

                                            @else
                                                <li class="dropdown-item px-0">
                                                    <a class="px-3 d-flex" href="{{get_user_website_edit_url($website['id'])}}" target="new">
                                                        Choose a Template
                                                    </a>
                                                </li>
                                            @endif

                                            <li class="dropdown-item px-0">
                                                <a class="px-3 d-flex" href="#" onclick='Livewire.emit("openModal", "panel::user-website-transfer", {{ json_encode(["websiteId" => $website->id]) }})'>
                                                    Transfer website
                                                </a>
                                            </li>

                                            <li class="dropdown-item px-0">
                                                <a class="px-3 d-flex" href="#" onclick='Livewire.emit("openModal", "panel::user-website-delete", {{ json_encode(["websiteId" => $website->id]) }})'>
                                                    Delete website
                                                </a>
                                            </li>
                                        </ul>
                                    </div>

                                    <h4 class="card-title">
                                        {{$website['name']}}
                                    </h4>

                                    @if(!$website['is_template_installed'])
                                        <div class="text-muted">Uncompleted</div>
                                    @else
                                        <div class="text-muted">Template <span class="text-black">{{$website->templateName()}}</span></div>
                                    @endif

                                    <div class="mt-2">

                                        <style>
                                            .label-danger {
                                                background: rgba(255, 2, 2, 0.16);
                                                color: #e35b5b;
                                                padding: 5px 10px;
                                                font-size: 12px;
                                            }
                                            .btn-site-publish {
                                                background: rgba(76, 175, 80, 0.15);
                                                color: #4caf50;
                                                padding: 5px 10px;
                                                font-size: 12px;
                                            }
                                            .btn-site-unpublished {
                                                background: rgba(255, 2, 2, 0.16);
                                                color: #e35b5b;
                                                padding: 5px 10px;
                                                font-size: 12px;
                                            }
                                        </style>

                                        @if($activeSubscription)
                                            <div class="dropdown">
                                                <button class="btn {{$website['is_published'] ? 'btn-site-publish' : 'btn-site-unpublished'}} btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                    {{$website['is_published'] ? 'Published' : 'Unpublished'}}
                                                </button>
                                                <ul class="dropdown-menu">
                                                    <li><button type="button" wire:click="publishWebsite('{{$website['id']}}')" class="dropdown-item">Publish</button></li>
                                                    <li><button type="button" wire:click="unpublishWebsite('{{$website['id']}}')" class="dropdown-item">Unpublish</button></li>
                                                </ul>
                                            </div>
                                        @else
                                          <a href="{{site_url('projects/plans?subscribe_to_plan_id=22')}}">
                                              <span class="label-danger">Not published</span>
                                          </a>
                                        @endif
                                    </div>
                                </div>

                                <div class="mw-card-footer d-flex flex-wrap justify-content-between align-items-center">

                                    @if($website['is_template_installed'])
                                    <a href="https://{{$website['domain']}}" target="new" class="mb-xxl-0 mb-4">
                                        https://{{$website['domain']}}
                                    </a>
                                    @endif

                                    <div class="d-flex gap-2">
                                    <?php

                                    if(!getUserActiveSubscriptionPlanBySKU(user_id(), 'hosting')) { ?>
                                        <a class="btn btn-secondary panel-module-edit-website-button"  href="{{site_url('projects/plans?subscribe_to_plan_id=22')}}">
                                            Upgrade
                                        </a>
                                    <?php  } ?>

                                    @if($website['is_template_installed'])
                                        <a class="btn btn-secondary panel-module-edit-website-button" href="{{get_user_website_edit_url($website['id'])}}" target="_blank">
                                            <svg class="me-1 mb-1" xmlns="http://www.w3.org/2000/svg" height="24" viewBox="0 -960 960 960" width="24"><path d="M200-200h57l391-391-57-57-391 391v57Zm-80 80v-170l528-527q12-11 26.5-17t30.5-6q16 0 31 6t26 18l55 56q12 11 17.5 26t5.5 30q0 16-5.5 30.5T817-647L290-120H120Zm640-584-56-56 56 56Zm-141 85-28-29 57 57-29-28Z"/></svg>
                                            Edit website
                                        </a>
                                        <a class="btn btn-secondary panel-module-edit-website-button" href="{{get_user_website_settings_url($website['id'])}}" target="_blank">
                                            Admin
                                        </a>
                                    @else
                                        <a class="btn btn-secondary panel-module-edit-website-button" href="{{get_user_website_edit_url($website['id'])}}" target="_blank">
                                            <svg class="me-1 mb-1" xmlns="http://www.w3.org/2000/svg" height="24" viewBox="0 -960 960 960" width="24"><path d="M200-200h57l391-391-57-57-391 391v57Zm-80 80v-170l528-527q12-11 26.5-17t30.5-6q16 0 31 6t26 18l55 56q12 11 17.5 26t5.5 30q0 16-5.5 30.5T817-647L290-120H120Zm640-584-56-56 56 56Zm-141 85-28-29 57 57-29-28Z"/></svg>
                                            Choose a Template
                                        </a>
                                    @endif
                                    </div>

                                </div>
                            </div>

                        </div>
                        @endforeach


                        @if($websites->count() == 0)
                            <div class="col-md-3 my-3">
                                <a href="#" onclick='Livewire.emit("openModal", "panel::user-website-create")'>
                                    <div class="card" style="min-height: 273px;">
                                        <div class="card-body mb-0 d-flex align-items-center justify-content-center px-0 position-relative">
                                            <div href="#">
                                                <img src="{{modules_url()}}panel/img/mw-mywebsite-personal-plan-no-site.svg" alt="">
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        @endif

                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            @if($demoStatus['active'] && !$activeSubscription)
                                <div class="text-muted mt-4" style="font-weight: 200;">
                                    Your trial expires after {{$demoStatus['expiredAtText']}}, you can upgrade your plan at any time.
                                </div>
                            @endif
                        </div>
                    </div>





                </div>


                @include('panel::user.livewire.parts.websites-bottom')

            </div>
        </div>
    </div>

</div>
