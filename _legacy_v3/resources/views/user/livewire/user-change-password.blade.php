<div>

    <div class="mw-saas-my-profile">

        <div class="container">
            <div class="row">
                <div class="col-xl-6 col-lg-8 col-md-10 col-12 mx-auto">
                    <h3 class="profile-title text-center">
                        Change <span style="font-weight: 500;"> Password</span>
                    </h3>

                    <form method="post" autocomplete="off">

                        <div id="password-holder" class="mt-2">

                            <div class="mw-profile-input-wrapper">
                                <label for="currentPassword" class="form-label">Current Password</label>
                                <input type="password" autocomplete="off" wire:model="currentPassword" class="form-control" id="currentPassword">
                                @error('currentPassword') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>

                            <div class="mw-profile-input-wrapper">
                                <label for="newPassword" class="form-label">New Password</label>
                                <input type="password" autocomplete="off" wire:model="newPassword" class="form-control" id="newPassword">
                                @error('newPassword') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>

                            <div class="mw-profile-input-wrapper">
                                <label for="repeatPassword" class="form-label">Repeat Password</label>
                                <input type="password" autocomplete="off" wire:model="newPasswordConfirmation" class="form-control" id="repeatPassword">
                                @error('newPasswordConfirmation') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>

                        </div>

                        <button type="button" wire:click="save" class="btn uppercase btn-primary d-flex justify-content-center align-items-center w-100">
                            <div wire:loading wire:target="save">
                                <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> &nbsp
                                Changing...
                            </div>
                            <div wire:loading.remove wire:target="save">
                            Change
                            </div>
                        </button>

                    </form>

                </div>
            </div>
        </div>
    </div>
</div>
