<div>
    <div id="js-website-change-package-modal">
        <div class="modal-header">
            <h5 class="modal-title">Change website package</h5>
            <button type="button" class="btn-close mw-process-close-modal-button" wire:click="$emit('closeModal')"></button>
        </div>
        <div class="modal-body">

            <div class="form-group">
                <label class="control-label d-block">{{  _e("Server Plan") }}</label>
                @if(!empty($this->serverPlans))
                    <select wire:model="websiteServerPlanId" class="form-control">
                        @foreach($this->serverPlans as $serverPlan)
                            <option value="{{$serverPlan->id}}">{{$serverPlan->name}}</option>
                        @endforeach
                    </select>
                @endif
            </div>

            <br />
            <button type="button" wire:click="confirm" class="btn btn-primary">
                Change
            </button>

        </div>
    </div>
</div>
