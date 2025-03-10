<div>
    <div id="js-logout-modal">


        <div class="modal-header">
            <h5 class="modal-title">Logout</h5>
            <button type="button" class="btn-close mw-process-close-modal-button" wire:click="$emit('closeModal')"></button>
        </div>

        <div class="modal-body text-center">
            <div>
                <h5>Confirm your Logout</h5>
            </div>
            <p>
                Are you sure want to logout from your account?
            </p>
            <button type="button" class="btn btn-outline-success" wire:click="confirm">
                <span wire:loading wire:target="confirm">
                    <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                    Logout...
                </span>
                <span wire:loading.remove wire:target="confirm">
                Yes, log me out
                </span>
            </button>
        </div>
    </div>
</div>
