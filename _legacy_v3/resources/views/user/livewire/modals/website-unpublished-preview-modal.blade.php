<div>
    <div class="modal-header">
        <h5 class="modal-title">
                Website Unpublished Preview
        </h5>
        <button type="button" class="btn-close mw-process-close-modal-button" wire:click="$emit('closeModal')"></button>
    </div>
    <div class="modal-body">
        <p>You can share your website preview with others by providing them with the password.</p>

       <b>Your password: <strong>{{ $password }}</strong></b>
        <br />
        <b>
            Preview URL: <a href="https://{{ $previewUrl }}" target="_blank">https://{{ $previewUrl }}</a>
        </b>
    </div>
</div>
