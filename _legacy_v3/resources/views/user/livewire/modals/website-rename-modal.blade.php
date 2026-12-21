<div>
    <div id="js-website-rename-modal">
        <div class="modal-header">
            <h5 class="modal-title">Change project rename</h5>
            <button type="button" class="btn-close mw-process-close-modal-button" wire:click="$emit('closeModal')"></button>
        </div>
        <div class="modal-body">

            <div>
                <label class="control-label d-block">{{  _e("Name") }}</label>
                <input type="text" wire:model="name" class="form-control" />
                @error('name') <span class="text-danger">{{ $message }}</span> @enderror
            </div>

            <br />

            <button type="button" wire:click="confirm" class="btn btn-primary">
                <div wire:loading wire:target="confirm">
                    <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> &nbsp;
                </div>
                Rename
            </button>

        </div>
    </div>
</div>
