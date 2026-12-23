@if(!$website)
<h2>Website not found</h2>
@else

<div>
    <form>
        <div class="modal-header">
            <h5 class="modal-title">Website Transfer</h5>
            <button type="button" class="btn-close mw-process-close-modal-button" wire:click="$emit('closeModal')"></button>
        </div>
        <div class="modal-body" style="padding:35px;max-height: 500px;overflow-y: scroll">

            <div class="col">
                <label>Domain</label>
                <input type="text" value="{{$website['domain']}}" class="form-control" />
            </div>

            <div class="col mt-2">
                <label>Transfer To Email:</label>
                <input type="email" wire:model.lazy="transferToEmail" class="form-control" />
            </div>

            <div class="mt-4">
                <button type="button" wire:click="transfer" class="btn btn-outline-dark">
                    <span wire:loading wire:target="transfer" class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                     <span>Transfer</span>
                </button>
            </div>

        </div>
    </form>
</div>
@endif
