<style>
    .whitelabel-instructions-link {
        font-size: 30px;
        font-weight: bold;
        margin-top: 50px;
        display: block;
    }
</style>

<div>

<div class="mw-saas-my-plans">
    <div class="container">
        <div class="row">
            <div class="col-12 mx-auto text-center">


                <h2>{{get_option('brand_name', 'panel')}} <span style="font-weight: bold;">Licenses</span></h2>

                <p>
                    Open the power of {{get_option('brand_name', 'panel')}} with a license that fits your needs.
                </p>

                <img class="mw-plans-dash" src="{{modules_url('/')}}panel/img/plans-dash-mark.png" alt="logo">


                <p class="my-0">
                    Select the license that fits your needs and purchase it.
                </p>

                <div class="col-xl-8 col-md-10 col-12 mx-auto mw-process-plans-card mw-process-plans-card">

                    @foreach($plans as $plan)
                    <div class="d-flex flex-wrap align-items-center @if($plan['stripped']) mw-plans-stripped @endif mw-plans-boxes"  @if($plan['freeze']) style="opacity: 0.5;" @endif>

                    <div class="col-lg-5 col-sm-6 col-12 title-plan text-md-start text-center my-lg-0 my-2">{{$plan['name']}}</div>
                    <div class="col-lg-5 col-sm-6 col-12 d-flex align-items-center justify-content-md-start justify-content-center my-lg-0 my-2">

                        @if(!empty($plan['discount_price']))
                        <p class="col-lg-4 my-0 mw-plans-prices mw-plans-price-new px-1"><s>{{$plan['display_price']}}</s> {{$plan['discount_price']}}</p>
                        <p class="col-lg-5 my-0 mw-plans-prices mw-plans-promo px-1">{{$plan['save_price']}}</p>
                        @else
                            <p class="col-lg-3 my-0 mw-plans-prices mw-plans-old px-1">{{$plan['display_price']}}</p>
                        @endif

                        <p class="col-lg-3 my-0 mw-plans-prices mw-plans-new px-3">
                            {{ucfirst($plan['billing_interval'])}}
                        </p>
                    </div>
                    <div class="col-lg-2 col-12">
                        @if($plan['active'])
                                <span class="text-success">Active</span>
                            @else
                              @if($plan['freeze'])

                                <button style="font-size: 14px;" disabled="disabled" class="btn btn-primary d-flex align-items-center justify-content-center mw-plans-button-choose w-25 mx-auto my-lg-0 my-2">
                                    BUY
                                </button>

                              @else
                                <a href="{{route('user.websites.buy-license', $plan['id'])}}" style="font-size: 14px;"
                                        class="btn btn-primary d-flex align-items-center justify-content-center mw-plans-button-choose w-25 mx-auto my-lg-0 my-2">
                                    BUY
                                </a>
                                @endif
                            @endif
                        </div>
                    </div>
                    @endforeach

                    <div class="mt-5">
                    <small>* Please note that monthly plans are renewed automatically during one year. You can cancel the
                        <br> renewal anytime you want.</small>
                    </div>


                        <a class="whitelabel-instructions-link" href="<?php print site_url(); ?>white-label-license-instructions">Whitelabel License Instructions</a>

                </div>


                @if($myLicenses && $myLicenses->count() > 0)
                    <h3>My licenses</h3>
                    <div class="col-xl-8 col-md-10 col-12 mx-auto mw-process-plans-card mw-process-plans-card">
                        <div class="table-responsive">
                            <table class="table table-hover table-striped">
                                <thead>
                                <tr>
                                    <th class="font-weight-bold">{{_e('License')}}</th>
                                    <th class="font-weight-bold">{{_e('Expiration Date')}}</th>
                                    <th class="font-weight-bold">{{_e('Lifetime')}}</th>
                                    <th class="font-weight-bold">{{_e('Status')}}</th>
                                </tr>
                                </thead>

                                <tbody class="small">
                                @foreach ($myLicenses as $license)
                                    <tr>
                                        <td>
                                            <div class="mb-2">
                                                {{$license->licensedProductName}}
                                            </div>
                                            <div>
                                                {{$license->license_key}}
                                            </div>
                                        </td>
                                        <td>
                                            @if($license['is_lifetime'] == 1)
                                                No expiration
                                            @else
                                                {{$license['expiration_date']}}
                                            @endif

                                        </td>
                                        <td>
                                            @if($license['is_lifetime'] == 1)
                                                <span class="badge badge-success">Yes</span>
                                            @else
                                                <span class="badge badge-dark">No</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($license['status'] == 'active')
                                                <span class="badge badge-success">Active</span>
                                            @elseif($license['status'] == 'suspended')
                                                <span class="badge badge-warning">Suspended</span>
                                            @else
                                                <span class="badge badge-danger">Expired</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @else
                    <h6 class="mb-5">No licenses found...</h6>
                @endif

            </div>

        </div>
    </div>
</div>
</div>
