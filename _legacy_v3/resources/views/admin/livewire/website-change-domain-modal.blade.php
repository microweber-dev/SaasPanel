<div>
    <div id="js-website-change-domain-modal">
        <div class="modal-header">
            <h5 class="modal-title">Change website change domain</h5>
            <button type="button" class="btn-close mw-process-close-modal-button" wire:click="$emit('closeModal')"></button>
        </div>
        <div class="modal-body">

            <div class="mb-3">
                <label class="control-label d-block">{{  _e("Domain Type") }}</label>
                <select class="form-control" wire:model="domainType">
                    <option value="sub_domain">{{ _e("Subdomain") }}</option>
                    <option value="custom">{{ _e("Custom") }}</option>
                </select>
            </div>

            @if($domainType == 'sub_domain')
                <div class="input-group mb-3">
                    <input type="text" class="form-control" wire:model="subDomainName" placeholder="Subdomain Name">
                    <select class="form-control" wire:model="subDomain">
                        @foreach($freeDomains as $freeDomain)
                        <option value="{{$freeDomain}}">{{$freeDomain}}</option>
                        @endforeach
                    </select>
                </div>
            @else
            <div>
                <label class="control-label d-block">{{  _e("Custom Domain") }}</label>
                <input type="text" wire:model="customDomain" class="form-control" />
            </div>
            @endif

            <br />
            <button type="button" wire:click="confirm" class="btn btn-primary">
                <div wire:loading wire:target="confirm">
                    <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                </div> &nbsp; Change

            </button>

        </div>
    </div>
</div>
