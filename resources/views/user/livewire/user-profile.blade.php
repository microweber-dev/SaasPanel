<div>

    <div class="mw-saas-my-profile">

        <div class="container">
            <div class="row">
                <div class="col-xl-6 col-lg-8 col-md-10 col-12 mx-auto">

                    <h3 class="profile-title text-center">
                        Your <span style="font-weight: 500;">Profile</span>
                    </h3>

                    <form method="post">
                        <div class="mw-profile-input-wrapper">
                            <label for="exampleInputName1" class="form-label">First Name</label>
                            <input wire:model="firstName" type="text" placeholder="First name" class="form-control" id="exampleInputName1">
                            @error('firstName') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>

                        <div class="mw-profile-input-wrapper">
                            <label for="exampleInputName2" class="form-label">Last Name</label>
                            <input wire:model="lastName" type="text" placeholder="First name" class="form-control" id="exampleInputName2">
                            @error('lastName') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>

                        <div class="mw-profile-input-wrapper">
                            <label for="exampleInputEmail1" class="form-label">Your Email</label>
                            <input wire:model="email" disabled type="email" class="form-control" id="exampleInputEmail1">
                        </div>

                        <div class="mw-profile-input-wrapper">
                            <label for="exampleInputPhone1" class="form-label">Your Phone</label>
                            <input wire:model="phone" type="text" class="form-control" id="exampleInputPhone1">
                        </div>

                        <a href="{{route('user.websites.change-password')}}" target="_new" class="change-password uppercase">
                            Change Password
                        </a>

                        <button type="button" wire:click="save" class="btn uppercase btn-primary d-flex justify-content-center align-items-center w-100">
                            <div wire:loading wire:target="save">
                                <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> &nbsp
                                Updating...
                            </div>
                            <div wire:loading.remove wire:target="save">
                            Update
                            </div>
                        </button>

                        <br />
                        <br />

                        <a href="{{route('billing.portal')}}" target="_blank">
                            <i class="mdi mdi-open-in-new"></i> Manage Billing Details
                        </a>


                    </form>

                </div>
            </div>
        </div>
    </div>
</div>
