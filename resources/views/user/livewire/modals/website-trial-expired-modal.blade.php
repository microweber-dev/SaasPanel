<div>
    <div class="modal-header">
        <h5 class="modal-title">Trial Expired</h5>
        <button type="button" class="btn-close mw-process-close-modal-button" wire:click="$emit('closeModal')"></button>
    </div>
    <div class="modal-body">
        <div class="alert alert-danger">
            Your trial has expired. Please upgrade your plan to continue creating new websites.
        </div>
        <a href="{{ route('user.websites.plans') }}" class="btn btn-primary">
            Upgrade
        </a>
    </div>
</div>
