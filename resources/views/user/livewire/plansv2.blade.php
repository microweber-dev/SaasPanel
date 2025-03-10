<div>
    @php
        if (isset($_GET['subscribe_to_plan_id'])) {
            $subscribeToPlanId = intval($_GET['subscribe_to_plan_id']);
            $findPlan = \MicroweberPackages\Billing\Models\SubscriptionPlan::where('id', $subscribeToPlanId)->first();
            if ($findPlan) {
    @endphp
    <script>
        setTimeout(function () {
            Livewire.emit("openModal", "panel::user-swap-plan", @php echo json_encode(["planId" => $subscribeToPlanId]) @endphp );
        }, 300);
    </script>
    @php
        }
    }
    @endphp

    <div class="mw-saas-my-plans">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12 mx-auto text-center">

                    @if($demoStatus['expired'] && !$activeSubscription)
                        <h2>Your trial period is over!</h2>
                        <br/>
                        <h3>Purchase your business plan now.</h3>
                    @endif

                    @if($demoStatus['active'] && !$activeSubscription)
                        <h2>Your Plan: <span style="font-weight: bold;">Personal</span> (Free trial)</h2>

                        <div class="p-4 col-lg-6 col-md-10 col-12 mw-plans-card d-flex flex-wrap mx-auto justify-content-center align-items-center position-relative"
                             style="background-color: #f5f5f5;">
                            <p class="plans-free-trial-box">
                                Active until: <b>{{$demoStatus['expiredAtFormated']}}</b>
                            </p>
                        </div>

                        <br/>
                        <p>
                            <i>Plan limits: </i>
                            <b>1 website, 500 pages, 1GB storage, <br/>All templates, All Layouts, No ads, Custom
                                Domain, Premium Support </b>
                        </p>
                    @endif


                    @if($activeSubscription)
                        <h2>Your Plan: <span style="font-weight: bold;">{{$activeSubscription['name']}}</span></h2>

                        <p>
                            {!! $activeSubscription['description'] !!}
                        </p>
                    @else

                        @if(!$demoStatus['active'] && !$demoStatus['expired'])
                            <div class="col-lg-6 col-md-10 col-12 mw-plans-card d-flex flex-wrap mx-auto justify-content-center align-items-center position-relative">
                                <div class="mw-plans-questionmark-wrapper">
                                    <img class="mw-plans-questionmark"
                                         src="{{modules_url('/')}}panel/img/plans-question-mark.png" alt="logo">
                                    <span class="mw-plans-question-tooltiptext">After the trial period is over, you can either return to the Free Plan or upgrade to a paid plan. Either way, your website will be saved and won't be unpublished. However, some paid features such as a custom domain, won't be available on the Free Plan. Start your trial now, no card required. </span>
                                </div>
                                <h6 class="mb-0" style="font-size: 24px; font-weight: bold;">Activate your {{get_option('brand_name', 'panel')}}
                                    Personal Plan for free.</h6>
                                <div class="col-md-12 d-flex justify-content-center">
                                    <div style="width:270px">
                                        <a href="#"
                                           onclick='Livewire.emit("openModal", "panel::user-activate-free-trial")'
                                           class="btn btn-primary d-flex align-items-center justify-content-center">
                                            Activate 15 Days Free Trial
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endif
                    @endif


                    <img class="mw-plans-dash" src="{{modules_url('/')}}panel/img/plans-dash-mark.png" alt="logo">


                    <p class="my-0">
                        Select the right Plan for you and purchase it in one click:
                    </p>

                        <script>
                            function billingInterval(interval) {

                                document.querySelectorAll('.btn-outline-dark').forEach(function(button) {
                                    button.classList.remove('active');
                                });

                                $('.mw-plans-price-list .mw-price-list-column').hide();
                                $('.mw-plans-price-list .mw-price-list-column.' + interval).show();

                                document.querySelector('.btn-outline-dark[onclick="billingInterval(\'' + interval + '\')"]').classList.add('active');
                            }

                            document.addEventListener('livewire:load', function () {
                                billingInterval('monthly');
                            });
                        </script>

                    <div class="mw-plans-price-list">
                        <div class="mw-saas-my-plans mw-pricing-page-wrapper-white-color-theme">
                                <div class="mw-plans-switch-buttons py-3">
                                    <div class="btn-group" role="group" aria-label="Basic outlined example">
                                        <button type="button" class="btn btn-outline-dark " onclick="billingInterval('monthly')">Monthly Plans</button>
                                        <button type="button" class="btn btn-outline-dark "  onclick="billingInterval('annually')">Annual Plans</button>
                                    </div>
                                </div>
                            <div class="row justify-content-center">

                                @foreach($plans as $plan)

                                    @php

                                    @endphp
                                    <div class="mw-price-list-column px-0 col-xl-2 col-md-4 col-sm-6 col-12 mx-0 my-3 {{$plan['billing_interval']}}"
                                         @if($plan['freeze']) style="opacity: 0.5;" @endif>
                                        <div class="card h-100 mx-1 mw-price-page-boxes mw-white-color-elements text-center">
                                            <div class="card-body p-0 text-start d-flex flex-column flex-wrap text-center">
                                                <div class="mb-5">
                                                    <h5 class="font-weight-bold">{{$plan['name']}}</h5>

                                                    <div class="my-4 text-center">
                                                        @if(!empty($plan['discount_price']))
                                                            <span class="badge bg-primary mw-prices-page-badge badge-free">{{$plan['save_price']}}</span>

                                                            <p class="fs-3 font-weight-bold">
                                                                <s class="fs-6 font-weight-normal">{{$plan['display_price']}}</s> {{$plan['discount_price']}}
                                                            </p>
                                                        @else
                                                            <p class="fs-3 font-weight-bold mw-plans-prices mw-plans-old px-1 text-center mx-auto">{{$plan['display_price']}}</p>
                                                        @endif
                                                    </div>

                                                    <p class="mw-prices-page-plans-description">
                                                        Creating a stunning website has never been easier! With our intuitive drag-and-drop interface, you can effortlessly design and customize your website without any coding skills.
                                                    </p>
                                                </div>
                                            </div>

                                            <div class="mt-auto">
                                                <div class="d-flex align-items-start justify-content-center flex-column mw-prices-page-plans-check-top">
                                                    <div class="d-flex gap-2">
                                                        <div class="mw-price-column mw-price-column-check"></div>
                                                        <p class="mw-prices-page-plans-features mb-1">14 days free
                                                            trial</p>
                                                    </div>

                                                    <div class="d-flex gap-2">
                                                        <div class="mw-price-column mw-price-column-check"></div>
                                                        <p class="mw-prices-page-plans-features mb-1">Limited pages</p>
                                                    </div>

                                                    <div class="d-flex gap-2">
                                                        <div class="mw-price-column mw-price-column-check"></div>
                                                        <p class="mw-prices-page-plans-features mb-1">Limited
                                                            storage</p>
                                                    </div>
                                                </div>


                                                @if($plan['active'])
                                                    <span class="text-success">Active</span>
                                                @else
                                                    @if($plan['freeze'])

                                                        <button style="font-size: 14px;" disabled="disabled"
                                                                class="kbtn mt-4 mb-0 w-100 kbtn--fx">
                                                            Choose
                                                        </button>

                                                    @else
                                                        <button style="font-size: 14px;"
                                                                onclick='Livewire.emit("openModal", "panel::user-swap-plan", {{ json_encode(["planId" => $plan['id']]) }})'
                                                                class="kbtn mt-4 mb-0 w-100 kbtn--fx">
                                                            Choose
                                                        </button>
                                                    @endif
                                                @endif

                                            </div>

                                        </div>
                                    </div>
                                @endforeach

                        {{--                                <div class="mt-5">--}}

                        {{--                                    <button class="mw-show-more-a" wire:click="showMore()">Show more</button>--}}

                        {{--                                    <small>* Please note that monthly plans are renewed automatically during one year.--}}
                        {{--                                        You can--}}
                        {{--                                        cancel the--}}
                        {{--                                        <br> renewal anytime you want.</small>--}}


                        {{--                                </div>--}}

                            </div>
                        </div>
                    </div>

                        <div class="mw-plans-price-list ">


                            {{-- <div class="row justify-content-center">
                                 @foreach($plans as $plan)
                                 <div class="mw-price-list-column px-0 col-xl-4 col-lg-6 col-md-8 col-12 my-xl-0 my-3">
                                     <div class="card h-100" @if($plan['active'])  style="background: #e1e1e1;" @endif>
                                         <div class="card-body p-0 text-center d-flex flex-column flex-wrap">
                                            <span class="mw-personal-plan-img-wrapper mx-auto">
                                                 <img src="{{modules_url('/')}}panel/img/mw-plans-png-1.png" alt="logo">
                                            </span>
                                             <p class="mw-price-list-plan">
                                                 {{$plan['name']}}
                                             </p>

                                             <p class="mw-price-text" style="margin-bottom: 40px !important;">
                                                {!! $plan['description'] !!}
                                             </p>
                                             <span style="font-weight: bold; font-size: 14px;">{{$plan['display_price']}} / {{$this->billingInterval}}</span>
                                             <p class="mw-price-text mt-1">with {{$this->billingInterval}} payment</p>
                                             <p class="mw-price-text" style="margin-top: 40px;">{{$plan['display_price']}} with {{$this->billingInterval}} payment</p>

                                         </div>
                                         <div class="mt-5">
                                             @if($plan['active'])
                                                 <button disabled="disabled" class="btn btn-primary">
                                                     Current Plan
                                                 </button>
                                             @else
                                                 @if($plan['freeze'])
                                                     <button disabled="disabled" class="btn btn-primary">
                                                         Choose
                                                     </button>
                                                 @else
                                                 <button onclick='Livewire.emit("openModal", "panel::user-swap-plan", {{ json_encode(["planId" => $plan['id']]) }})'
                                                         class="btn btn-primary">
                                                     Choose
                                                 </button>
                                                 @endif
                                             @endif
                                         </div>
                                     </div>
                                 </div>
                                 @endforeach
                             </div>--}}

{{--                            <livewire:panel::user-plans-informative/>--}}

                            <div class="col-md-9 mw-plans-bottom-footer text-center  mx-auto">
                                <p class="mt-0" style="font-size: 24px; margin-bottom: 65px; font-weight: 300;">We've
                                    got
                                    every detail covered to make your website both <br> functional and beautiful</p>

                                <a href="<?php print site_url('features') ?>" class="btn btn-primary" style="">All the
                                    Features of {{get_option('brand_name', 'panel')}}</a>
                            </div>

                            <hr style="color: #eeeeee; opacity: 1;">


                            <div id="faq-create-website">


                                <ul class="faq" style="list-style: none; font-weight: bold; ">

                                    <li class="text-start">

                                        <h5 style="font-weight: bold;">1. Can I build my own website without tech
                                            experience?</h5>
                                        <p style="font-size: 18px; font-weight: normal;" class="mt-0">Yes. {{get_option('brand_name', 'panel')}} is
                                            no-codding platform for building websites online. You are able to make your
                                            website only using your mouse and the drag and drop technology og
                                            {{get_option('brand_name', 'panel')}}. If
                                            you need assistance, check out our video tutorials for quick tips on how to
                                            use
                                            our easy-to-use website builder or contact us our support on live chat.</p>


                                    </li>

                                    <li class="text-start">

                                        <h5 style="font-weight: bold;">2. How to choose the right Plan for my
                                            website?</h5>
                                        <p style="font-size: 18px; font-weight: normal;" class="mt-0">
                                            Please check the plans and read more about them and the different benefits
                                            for
                                            each of it. Depending of your need you can purchases the right plan. We
                                            offer
                                            plans as for the individual users true to web design companies and to the
                                            other
                                            busies needs. If you can’t see the right plan for your need, please contact
                                            our
                                            sales
                                        </p>


                                    </li>

                                    <li class="text-start">

                                        <h5 style="font-weight: bold;">3. Can I cancel my subscription?</h5>
                                        <p style="font-size: 18px; font-weight: normal;" class="mt-0">Yes, you can do
                                            that
                                            anytime. If you cancel within 14 days of your yearly subscription you can
                                            get a
                                            refund. No refunds on monthly subscriptions.
                                        </p>


                                    </li>

                                    <li class="text-start">

                                        <h5 style="font-weight: bold;">4. Can I connect my own domain?</h5>
                                        <p style="font-size: 18px; font-weight: normal;" class="mt-0">Outsource you can.
                                            You
                                            just need to be on some of our plans different from the free trail and the
                                            option of it is available for use. If you have any question of how to do it,
                                            our
                                            support is on the line to help.</p>


                                    </li>

                                    <li class="text-start">

                                        <h5 style="font-weight: bold;">5. What are the benefits if I subscribe
                                            yearly?</h5>
                                        <p style="font-size: 18px; font-weight: normal;" class="mt-0">Paying yearly you
                                            actual save up to 30% of the monthly deal. </p>


                                    </li>

                                    <li class="text-start">

                                        <h5 style="font-weight: bold;">6. Can I switch to an other plan?</h5>
                                        <p style="font-size: 18px; font-weight: normal;" class="mt-0">Yes you can
                                            upgrade
                                            your plan any time, but you can’t downgrade the plan you choose. If you are
                                            not
                                            sure which plan is for you, drop us an email or contact sales and we will be
                                            glad to advice you.
                                        </p>


                                    </li>

                                    <li class="text-start">

                                        <h5 style="font-weight: bold;">7. Can I contact you if I get stuck with the
                                            system?</h5>
                                        <p style="font-size: 18px; font-weight: normal;" class="mt-0">Sure! You can
                                            contact
                                            us at anytime and we will help you with any issue that you have.
                                        </p>


                                    </li>

                                    <li class="text-start">

                                        <h5 style="font-weight: bold;">8. How do I get a refund?</h5>
                                        <p style="font-size: 18px; font-weight: normal;" class="mt-0">By subscribing
                                            annually, you are able to request a refund up to 14 days after the purchase.
                                            You can make it true your profile on the billing section or you can contact
                                            us
                                            and we will assist you with the refund.
                                        </p>


                                    </li>


                                </ul>
                            </div>

                        </div>

                    </div>

                </div>
            </div>
        </div>
    </div>
