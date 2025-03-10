<div>
    <div class="text-center">
        <p class="pricing-list-p my-0">PRICING</p>
        <h1 class="pricing-list-title">We have a plan for you</h1>
        <p class="pricing-list-subtitle">Choose the plan that fits your needs</p>
        <div class="mw-plans-switch-buttons py-3">
            <div class="btn-group" role="group" aria-label="Basic outlined example">
                <button type="button" class="btn btn-outline-dark @if($this->billingInterval == 'monthly') active @endif" wire:click="billingInterval('monthly')">Monthly Plans</button>
                <button type="button" class="btn btn-outline-dark @if($this->billingInterval == 'annually') active @endif" wire:click="billingInterval('annually')">Annual Plans</button>
            </div>
        </div>
    </div>

    <div class="row justify-content-center">
       @if(isset($plans))
       @foreach ($plans as $plan)
        <div class="mw-price-list-column ">
            <div class="card h-100">
                <div class="card-body p-0 text-center d-flex flex-column flex-wrap">

                   <span class="mw-personal-plan-img-wrapper mx-auto">
                        <img src="{{modules_url()}}{{$plan['img']}}" alt="logo">
                   </span>

                    <p class="mw-price-list-plan">{{$plan['name']}}</p>

                    <div class="mw-price-text">
                        {!! $plan['description'] !!}
                    </div>


                    {{--  <p class="mw-price-text" style="margin-bottom: 40px !important;">
                          {!! $plan['description'] !!}
                      </p>


                      <p class="mw-price-text mt-1">
                          {!! $plan['description2'] !!}
                      </p>
                      <p class="mw-price-text" style="margin-top: 40px; font-weight: bold;">
                          {!! $plan['description3'] !!}

                      </p>

                      <p class="mw-price-text" style="margin-top: 5px;">
                          {!! $plan['description4'] !!}
                      </p>--}}

                </div>


            </div>
        </div>
        @endforeach
        @endif
    </div>
</div>
