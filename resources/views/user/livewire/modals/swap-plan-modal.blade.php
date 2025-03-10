
@if(!$newPlan)

    <h2>Plan to swap is not found</h2>
@else



<div>
    <div id="js-website-rename-modal">
        <div class="modal-header">
            <h5 class="modal-title">Confirm Billing Action</h5>
            <button type="button" class="btn-close mw-process-close-modal-button" wire:click="$emit('closeModal')"></button>
        </div>
        <div class="modal-body mt-0">

            <div class="mb-1">
                @if(!empty($currentPlan))
                    <h4 class="text-muted">Are you sure you would like to switch billing plans?</h4>
                @else
                    <h4 class="text-muted">Are you sure you would like to subscribe to this billing plan?</h4>
                @endif
            </div>

            @if(!empty($currentPlan))
                <div class="mt-4">
                    Your current plan:
                    <h5>
                        {{ $currentPlan['name'] }}
                    </h5>
                </div>
            @endif

            <div class="mb-5 mt-6">
                <style>
                    .card-plan {
                        width:100%;
                        cursor: pointer;
                        box-shadow: 0px 0px 8px #e0e0e0;
                        border-radius:8px;
                        color:#2b2b2b;
                        position:relative;
                    }
                    .card-plan:hover {
                        box-shadow: 0px 0px 8px #ababab;
                        border-radius:8px;
                    }
                    .card-plan p {
                        color:#2b2b2b;
                    }
                    .card-plan-active {
                        width:100%;
                        cursor: pointer;
                        background:#2b2b2b;
                        color:#fff;
                        box-shadow: 0px 0px 8px #c0c0c0;
                        border-radius:8px;
                        position:relative;
                    }
                    .card-plan-active p {
                        color:#fff;
                    }
                    .save-price {
                        padding: 5px 8px;
                        font-size: 11px;
                        background: #1f9107;
                        color: #fff;
                        text-align: center;
                        font-weight: bold;
                        text-transform: uppercase;
                        line-height: 20px;
                        display: inline;
                        border-radius: 4px;
                        position: absolute;
                        top: 5px;
                        right: 5px;
                    }
                </style>

                <div class="d-block d-sm-flex gap-4" style="width:100%;">
                    <div
                        wire:click="selectPlanId('{{ $newPlan['id'] }}')"
                        class="@if($selectedPlanId == $newPlan['id']) card-plan-active @else card-plan @endif mb-sm-0 mb-4">
                        <div style="padding: 41px 15px;">
                            <h5>
                                {{ $newPlan['name'] }}
                            </h5>
                            <div>
                                @if(!empty($newPlan['discount_price']))
                                    <span><s style="font-size:16px;">{{$newPlan['display_price']}}</s> <b>{{$newPlan['discount_price']}}</b></span>
                                    @if(!empty($newPlan['save_price']))
                                        <span>({{ucfirst($newPlan['save_price'])}})</span>
                                    @endif
                                @else
                                    <span>{{$newPlan['display_price']}}</span>
                                @endif
                            </div>
                            <div class="mt-2">{{ucfirst($newPlan['billing_interval'])}}</div>
                        </div>
                        @if(!empty($newPlan['save_price_badge']))
                        <div class="save-price">{{ucfirst($newPlan['save_price_badge'])}}</div>
                        @endif
                    </div>
                    @if(!empty($alternativePlan))
                    <div
                        wire:click="selectPlanId('{{ $alternativePlan['id'] }}')"
                        class="@if($selectedPlanId == $alternativePlan['id']) card-plan-active @else card-plan @endif ">
                        <div>
                            <div style="padding: 41px 15px;">
                                <h5>
                                    {{ $alternativePlan['name'] }}
                                </h5>
                                <div class="mb-2">
                                    @if(!empty($alternativePlan['discount_price']))
                                        <span><s style="font-size:16px;">{{$alternativePlan['display_price']}}</s> <b>{{$alternativePlan['discount_price']}}</b></span>
                                        @if(!empty($alternativePlan['save_price']))
                                            <span>({{ucfirst($alternativePlan['save_price'])}})</span>
                                        @endif
                                    @else
                                        <span>{{$alternativePlan['display_price']}}</span>
                                    @endif
                                </div>
                                <div class="mt-2">{{ucfirst($alternativePlan['billing_interval'])}}</div>
                            </div>
                            @if(!empty($alternativePlan['save_price_badge']))
                            <div class="save-price">{{ucfirst($alternativePlan['save_price_badge'])}}</div>
                            @endif
                        </div>
                    </div>
                    @else
                    <div style="width:100%"></div>
                    @endif
                </div>

            </div>

            <button type="button" wire:click="$emit('closeModal')" class="btn btn-outline-secondary">
                Nevermind
            </button>

            <button type="button" wire:click="confirm" class="btn btn-primary">
                <div wire:loading wire:target="confirm">
                    <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> &nbsp;
                </div>
                Confirm
            </button>

        </div>
    </div>
</div>


@endif
