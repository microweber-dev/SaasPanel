<div>
    @php
    if (isset($_GET['subscribe_to_plan_id'])) {
        $subscribeToPlanId = intval($_GET['subscribe_to_plan_id']);
        $findPlan = \MicroweberPackages\Billing\Models\SubscriptionPlan::where('id', $subscribeToPlanId)->first();
        if ($findPlan) {
    @endphp
        <script>
            setTimeout(function() {
                Livewire.emit("openModal", "panel::user-swap-plan", @php echo json_encode(["planId" => $subscribeToPlanId]) @endphp );
            }, 300);
        </script>
        @php
        }
    }
    @endphp

    <style>
      .mw-panel-module-plans-price-list {
          margin-top: 0 !important;
      }

      .mw-prices-page-badge {
          font-size: 14px;
      }
    </style>


<div class="mw-saas-my-plans">
    <div class="container">

        @php
            $status = request()->get('status');
        @endphp

        @if($status == 'no-subscription')
            <div style="width:772px;margin:0 auto">
                <div class="alert alert-danger" role="alert">
                    You don't have an active subscription. Please subscribe to a plan to continue using the service.
                </div>
            </div>
        @endif


        <div class="row">

            <div class="col-12 mx-auto text-center">


                @if($demoStatus['expired'] && !$activeSubscription)
                    <h2>Your trial period is over!</h2>
                    <br />
                    <h3>Purchase your business plan now.</h3>
                @endif

                @if($demoStatus['active'] && !$activeSubscription)
                <h2>Your Plan: <span style="font-weight: bold;">Personal</span> (Free trial)</h2>

               <div class="p-4 col-lg-6 col-md-10 col-12 mw-plans-card d-flex flex-wrap mx-auto justify-content-center align-items-center position-relative" style="background-color: #f5f5f5;">
                   <p class="plans-free-trial-box">
                       Active until: <b>{{$demoStatus['expiredAtFormated']}}</b>
                   </p>
               </div>

                    <br />
                    <p>
                        <i>Plan limits: </i>
                        <b>1 website, 500 pages, 1GB storage, <br />All templates, All Layouts, No ads, Custom Domain, Premium Support </b>
                    </p>
                @endif


                @if($activeSubscription)
                <h2>Your Plan: <span style="font-weight: bold;">{{$activeSubscription['name']}}</span></h2>

                @else

                    @if(!$demoStatus['active'] && !$demoStatus['expired'])
                    <div class="col-lg-6 col-md-10 col-12 mw-plans-card d-flex flex-wrap mx-auto justify-content-center align-items-center position-relative">
                        <div class="mw-plans-questionmark-wrapper">
                            <img class="mw-plans-questionmark" src="{{modules_url('/')}}panel/img/plans-question-mark.png" alt="logo">
                            <span class="mw-plans-question-tooltiptext">After the trial period is over, you can either return to the Free Plan or upgrade to a paid plan. Either way, your website will be saved and won't be unpublished. However, some paid features such as a custom domain, won't be available on the Free Plan. Start your trial now, no card required. </span>
                        </div>
                        <h6 class="mb-0" style="font-size: 24px; font-weight: bold;">Activate your {{get_option('brand_name', 'panel')}} Personal Plan for free.</h6>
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

                <div class="mw-plans-price-list mw-pricing-page-wrapper-white-color-theme mw-panel-module-plans-price-list">
                        <div class="row justify-content-center mw-plans-boxes">

                            <div>
                                <div class="mw-plans-switch-buttons py-3 mt-3 text-center mw-white-color-elements mb-3">
                                    <div class="btn-group" role="group" aria-label="Basic outlined example">
                                        <button type="button" onclick="setState('monthly')"
                                                class="btn btn-outline-dark btn-md py-2 px-3 font-weight-bold js-show-monthly-plans mw-plans-button-active" style="font-weight: bold;">
                                            Monthly
                                        </button>
                                        <button type="button" onclick="setState('annually')"
                                                class="btn btn-outline-dark btn-md py-2 px-3 font-weight-bold js-show-annual-plans" style="font-weight: bold;">
                                            Yearly   <span style="font-size: 12px; font-weight: 400; color: #2cd200 !important;"> &nbsp; SAVE 20%</span>
                                        </button>
                                    </div>
                                </div>

                            </div>
                            <div class="row justify-content-center mw-plans-price-list-foreach">
                                @foreach($plans as $index => $plan)
                                    @php
                                        $billing_interval = $plan['billing_interval'];
                                    @endphp

                                    @if ($billing_interval)
                                        <div class="js-tab-monthly mw-price-list-column px-0 col-lg-4 col-md-6 col-12 mx-0 my-3 plan-interval-{{$billing_interval}}" @if($plan['freeze']) style="opacity: 0.5;" @endif>
                                            <div class="card h-100 mx-1 mw-white-color-elements">
                                                <div class="p-0 text-start d-flex flex-column flex-wrap">
                                                    <span class="badge mw-prices-page-badge">{{$plan['name']}}</span>
                                                    <div class="mb-2 text-center">
                                                        <h4 class="my-4">
                                                        <span class="font-weight-bold mw-prices-page-plans-price">
                                                            @if(!empty($plan['discount_price']))
                                                                <span class="my-0 mw-plans-prices mw-plans-price-new px-1 font-weight-bold d-flex align-items-center gap-2 mx-auto justify-content-center"><s>{{$plan['display_price']}}</s> {{$plan['discount_price']}}</span>
                                                                <small class="my-0 mw-plans-prices mw-plans-promo px-1 d-flex mx-auto mt-1 d-flex justify-content-center" style="font-size: 12px;">  {{$plan['save_price']}}</small>
                                                            @else
                                                                <span class="my-0 mw-plans-prices mw-plans-old font-weight-bold px-1 ">{{$plan['display_price']}}</span>
                                                                <span class="my-0 mw-plans-prices mw-plans-promo px-1 d-flex mx-auto mt-1 d-flex justify-content-center" style="font-size: 12px;">{{$billing_interval}}</span>
                                                            @endif
                                                        </span>
                                                        </h4>

                                                    </div>
                                                </div>

                                                <div class="d-flex align-items-start justify-content-center flex-column mw-prices-page-plans-check-top pt-3">
                                                    {!! $plan['description'] !!}
                                                </div>

                                                <div class="mt-auto">
                                                    @if($plan['active'])
                                                        <span class="text-success">Active</span>
                                                    @else
                                                        @if($plan['freeze'])
                                                            <button style="font-size: 14px;" disabled="disabled" class="btn btn-primary d-flex align-items-center justify-content-center mw-plans-button-choose w-25 mx-auto my-lg-0 my-2">
                                                                Choose
                                                            </button>
                                                        @else
                                                            <button style="font-size: 14px;"
                                                                    onclick='Livewire.emit("openModal", "panel::user-swap-plan", {{ json_encode(["planId" => $plan['id']]) }})'
                                                                    class="mw-plans-button-choose kbtn mt-4 mb-0 w-100">
                                                                Choose
                                                            </button>
                                                        @endif
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    </div>

                <div class="mw-plans-price-list ">
{{--                    <livewire:panel::user-plans-informative />--}}

                    <div class="col-md-9 mw-plans-bottom-footer text-center  mx-auto">
                        <h3 class="mt-0 font-weight-normal">We've got every detail covered to make your website both <br> functional and beautiful</h3>

                        <a target="_blank" href="<?php print site_url('features') ?>" class="btn btn-primary" style="">See all features of Website Builder</a>
                    </div>

                    <hr style="color: #eeeeee; opacity: 1;">


                    <div id="faq-create-website">

                        @php
                            $faq = get_option('faq', 'panel');
                        @endphp

                        @if ($faq)
                            {!! $faq !!}
                            <br/>
                            <br/>
                            <br/>
                        @else
                        <ul class="faq" style="list-style: none; font-weight: bold; ">

                            <li class="text-start">

                                <h5 style="font-weight: bold;">1. Can I build my own website without tech experience?</h5>
                                <p style="font-size: 18px; font-weight: normal;" class="mt-0">Yes. {{get_option('brand_name', 'panel')}} is no-codding platform for building websites online. You are able to make your website only using your mouse and the drag and drop technology og {{get_option('brand_name', 'panel')}}. If you need assistance, check out our video tutorials for quick tips on how to use our easy-to-use website builder or contact us our support on live chat.</p>


                            </li>

                            <li class="text-start">

                                <h5 style="font-weight: bold;">2. How to choose the right Plan for my website?</h5>
                                <p style="font-size: 18px; font-weight: normal;" class="mt-0">
                                    Please check the plans and read more about them and the different benefits for each of it. Depending of your need you can purchases the right plan. We offer plans as for the individual users true to web design companies and to the other busies needs. If you can’t see the right plan for your need, please contact our sales
                                </p>


                            </li>

                            <li class="text-start">

                                <h5 style="font-weight: bold;">3. Can I cancel my subscription?</h5>
                                <p style="font-size: 18px; font-weight: normal;" class="mt-0">Yes, you can do that anytime. If you cancel within 14 days of your yearly subscription you can get a refund. No refunds on monthly subscriptions.
                                </p>


                            </li>

                            <li class="text-start">

                                <h5 style="font-weight: bold;">4. Can I connect my own domain?</h5>
                                <p style="font-size: 18px; font-weight: normal;" class="mt-0">Outsource you can. You just need to be on some of our plans different from the free trail and the option of it is available for use. If you have any question of how to do it, our support is on the line to help.</p>


                            </li>

                            <li class="text-start">

                                <h5 style="font-weight: bold;">5. What are the benefits if I subscribe yearly?</h5>
                                <p style="font-size: 18px; font-weight: normal;" class="mt-0">Paying yearly you actual save up to 30% of the monthly deal.  </p>


                            </li>

                            <li class="text-start">

                                <h5 style="font-weight: bold;">6. Can I switch to an other plan?</h5>
                                <p style="font-size: 18px; font-weight: normal;" class="mt-0">Yes you can upgrade your plan any time, but you can’t downgrade the plan you choose. If you are not sure which plan is for you, drop us an email or contact sales and we will be glad to advice you.
                                </p>


                            </li>

                            <li class="text-start">

                                <h5 style="font-weight: bold;">7. Can I contact you if I get stuck with the system?</h5>
                                <p style="font-size: 18px; font-weight: normal;" class="mt-0">Sure! You can contact us at anytime and we will help you with any issue that you have.
                                </p>


                            </li>

                            <li class="text-start">

                                <h5 style="font-weight: bold;">8. How do I get a refund?</h5>
                                <p style="font-size: 18px; font-weight: normal;" class="mt-0">By subscribing annually, you are able to request a refund up to 14 days after the purchase.
                                    You can make it true your profile on the billing section or you can contact us and we will assist you with the refund.
                                </p>


                            </li>


                        </ul>
                        @endif

                    </div>

                </div>

            </div>

        </div>
    </div>
</div>

{{--    @if (is_admin())--}}

{{--        <style>--}}



{{--        <div class="informative-box alert-danger p-5 w-100 text-center mt-5">--}}
{{--            <h1> /// TEST INSTANCE BELOW --- ONLY FOR ADMINS /// </h1>--}}
{{--        </div>--}}


{{--        <div class="mw-saas-my-plans">--}}
{{--        <div class="container-fluid">--}}
{{--            <div class="row">--}}
{{--                <div class="col-12 mx-auto text-center">--}}


{{--                    <div class="col-xl-8 col-md-10 col-12 mx-auto mw-process-plans-card mw-process-plans-card">--}}

{{--                        @foreach($plans as $plan)--}}
{{--                            <div class="d-flex flex-wrap align-items-center @if($plan['stripped']) mw-plans-stripped @endif mw-plans-boxes"  @if($plan['freeze']) style="opacity: 0.5;" @endif>--}}

{{--                                <div class="col-lg-5 col-sm-6 col-12 title-plan text-md-start text-center my-lg-0 my-2">{{$plan['name']}}</div>--}}
{{--                                <div class="col-lg-5 col-sm-6 col-12 d-flex align-items-center justify-content-md-start justify-content-center my-lg-0 my-2">--}}

{{--                                    @if(!empty($plan['discount_price']))--}}
{{--                                        <p class="col-lg-4 my-0 mw-plans-prices mw-plans-price-new px-1"><s>{{$plan['display_price']}}</s> {{$plan['discount_price']}}</p>--}}
{{--                                        <p class="col-lg-6 my-0 mw-plans-prices mw-plans-promo px-1">{{$plan['save_price']}}</p>--}}
{{--                                    @else--}}
{{--                                        <p class="col-lg-3 my-0 mw-plans-prices mw-plans-old px-1">{{$plan['display_price']}}</p>--}}
{{--                                    @endif--}}
{{--                                </div>--}}
{{--                                <div class="col-lg-2 col-12">--}}
{{--                                    @if($plan['active'])--}}
{{--                                        <span class="text-success">Active</span>--}}
{{--                                    @else--}}
{{--                                        @if($plan['freeze'])--}}

{{--                                            <button style="font-size: 14px;" disabled="disabled" class="btn btn-primary d-flex align-items-center justify-content-center mw-plans-button-choose w-25 mx-auto my-lg-0 my-2">--}}
{{--                                                Choose--}}
{{--                                            </button>--}}

{{--                                        @else--}}
{{--                                            <button style="font-size: 14px;"--}}
{{--                                                    onclick='Livewire.emit("openModal", "panel::user-swap-plan", {{ json_encode(["planId" => $plan['id']]) }})'--}}
{{--                                                    class="btn btn-primary d-flex align-items-center justify-content-center mw-plans-button-choose w-25 mx-auto my-lg-0 my-2">--}}
{{--                                                Choose--}}
{{--                                            </button>--}}
{{--                                        @endif--}}
{{--                                    @endif--}}
{{--                                </div>--}}
{{--                            </div>--}}
{{--                        @endforeach--}}

{{--                        <div class="mt-5">--}}

{{--                            --}}{{--   <button class="mw-show-more-a" wire:click="showMore()">Show more</button>--}}
{{--           --}}
{{--                            <small>* Please note that monthly plans are renewed automatically during one year. You can cancel the--}}
{{--                                <br> renewal anytime you want.</small>--}}


{{--                        </div>--}}

{{--                    </div>--}}

{{--                </div>--}}
{{--            </div>--}}
{{--        </div>--}}
{{--    </div>--}}
{{--    @endif--}}
</div>


<script>
    $(document).ready(function () {

        mws.ui.buttons();
    });


    mwPriceBoxesBgColor = ['#fef5ff', '#fff', '#fffaf5', '#f5f8ff'];
    mwPriceBoxesBadgeColor = ['#FF5ADE', '#000000', '#FB8500', '#0201FB'];

    document.querySelectorAll('.plan-interval-monthly .mw-white-color-elements').forEach((el, index) => {
        el.style.backgroundColor = mwPriceBoxesBgColor[index] || mwPriceBoxesBgColor[0];
    });

    document.querySelectorAll('.plan-interval-annually .mw-white-color-elements').forEach((el, index) => {
        el.style.backgroundColor = mwPriceBoxesBgColor[index] || mwPriceBoxesBgColor[0];
    });



    document.querySelectorAll('.plan-interval-monthly .mw-prices-page-badge').forEach((el, index) => {
        el.style.backgroundColor = mwPriceBoxesBadgeColor[index] || mwPriceBoxesBadgeColor[0];
    });

    document.querySelectorAll('.plan-interval-annually .mw-prices-page-badge').forEach((el, index) => {
        el.style.backgroundColor = mwPriceBoxesBadgeColor[index] || mwPriceBoxesBadgeColor[0];
    });




    setState = function (state) {
        $('[class*="plan-interval-"]').hide().filter('.plan-interval-' + state).show();
    }
    $(document).ready(function () {
       setState('monthly');

    });


    $('.js-show-monthly-plans').click(function (e) {
        $('.js-show-monthly-plans').addClass('mw-plans-button-active');
        $('.js-show-annual-plans').removeClass('mw-plans-button-active');
    });

    $('.js-show-annual-plans').click(function (e) {
        $('.js-show-annual-plans').addClass('mw-plans-button-active');
        $('.js-show-monthly-plans').removeClass('mw-plans-button-active');

    });

</script>
