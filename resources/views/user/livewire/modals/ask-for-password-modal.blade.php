<div>

    <script>
        window.addEventListener('failedPasswordConfirm', event => {
            $('.js-afp-password').effect("shake",{}, 300);
        });
    </script>

    <div id="js-ask-for-password-modal">
        <div class="modal-header">
            <h5 class="modal-title">Confirm password to continue</h5>
            <button type="button" class="btn-close mw-process-close-modal-button" wire:click="$emit('closeModal')"></button>
        </div>
        <div class="modal-body">

            <p>
                You are about to perform an action that requires your password to confirm.
            </p>

            <div>
                Password <br/>
                <input type="password" wire:keydown.enter="confirm" required="required" class="form-control js-afp-password" wire:model="password">

                @error('password')
                <span class="text text-danger">{{ $message }}</span>
                @enderror
            </div>

            <br />
            <button type="button" wire:click="confirm" class="btn btn-primary">
                Confirm Password
            </button>

        </div>
    </div>
</div>
