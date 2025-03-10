<div>
    <div class="modal-header">
        <h5 class="modal-title">You have reached the limit</h5>
        <button type="button" class="btn-close mw-process-close-modal-button" wire:click="$emit('closeModal')"></button>
    </div>
    <div class="modal-body">
        <div class="alert alert-danger">
            You have reached the limit. Please upgrade your plan to create more websites.
        </div>
        <a href="{{ route('user.websites.plans') }}" class="btn btn-primary">
            Upgrade
        </a>
    </div>
</div>
