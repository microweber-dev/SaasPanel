<div>

    <div class="mw-saas-login-form mw-saas-login-form-background d-flex align-items-center justify-content-center"
         style="background-image: url('<?php print template_url(); ?>auth/img/mw-login-process-bg.jpg');">
        <div class="container">
            <div class="col-xl-4 col-lg-6 col-md-10 col-12 mx-auto">

                <form action="#" id="user_registration_form_holder" method="post">

                    @include('panel::user.livewire.auth.brand')

                    <div class="px-lg-4 px-0">
                        <label for="exampleInputName1" class="form-label mb-0"></label>
                        <div class="mw-login-process-placeholder-wrapper position-relative">
                            <input required type="text" wire:model.lazy="firstName"
                                   class="form-control @error('firstName') is-invalid @enderror" id="exampleInputName1"
                                   aria-describedby="nameHelp">
                            <span class="mw-login-process-placeholder">First name</span>
                        </div>
                        @error('firstName')
                        <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="px-lg-4 px-0">
                        <label for="exampleInputName11" class="form-label mb-0"></label>
                        <div class="mw-login-process-placeholder-wrapper position-relative">
                            <input required type="text" wire:model.lazy="lastName"
                                   class="form-control @error('lastName') is-invalid @enderror" id="exampleInputName11"
                                   aria-describedby="nameHelp">
                            <span class="mw-login-process-placeholder">Last name</span>
                        </div>
                        @error('lastName')
                        <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="px-lg-4 px-0">
                        <label for="exampleInputEmail1" class="form-label mb-0"></label>
                        <div class="mw-login-process-placeholder-wrapper position-relative">
                            <input required type="email" wire:model.lazy="email"
                                   class="form-control @error('email') is-invalid @enderror" id="exampleInputEmail1"
                                   aria-describedby="emailHelp">
                            <span class="mw-login-process-placeholder">Email address</span>
                        </div>
                        @error('email')
                        <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="px-lg-4 px-0">
                        <label for="exampleInputPassword1" class="form-label mb-0"></label>
                        <div class="mw-login-process-placeholder-wrapper position-relative">
                            <input required type="password" wire:model.lazy="password"
                                   class="form-control @error('password') is-invalid @enderror"
                                   id="exampleInputPassword1">
                            <span class="mw-login-process-placeholder">Password</span>
                        </div>
                        @error('password')
                        <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="px-lg-4 px-0">
                        <label for="exampleInputPassword2" class="form-label mb-0"></label>
                        <div class="mw-login-process-placeholder-wrapper position-relative">
                            <input required type="password" wire:model.lazy="repeatPassword"
                                   class="form-control @error('repeatPassword') is-invalid @enderror"
                                   id="exampleInputPassword2">
                            <span class="mw-login-process-placeholder"><?php _e("Repeat Password"); ?></span>
                        </div>
                        @error('repeatPassword')
                        <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    @include('panel::user.livewire.auth.captcha')

                    @error('success')
                    <div class="text-success">{!! $message !!}</div>
                    @enderror

                    <div class="d-flex justify-content-center mt-5">
                        <button type="button" wire:click="register" class="btn btn-primary">

                                   <span wire:loading wire:target="register">
                                    <span class="spinner-border spinner-border-sm text-primary" role="status"></span>
                                    Sign up...
                                </span>

                            <span wire:loading.remove wire:target="register">
                                    Sign up
                                </span>

                        </button>
                    </div>

                    <div class="my-4 text-center">
                        <span class="mw-register-terms-span mx-1" href="">By creating an account, you agree to our <br>
                            <a class="text-decoration-underline" style="text-decoration: underline; color: #ffffff;"
                               target="_blank"
                               href="<?php print site_url('terms-and-conditions') ?>">Terms of Services</a>  and
                            <a target="_blank" class="text-decoration-underline"
                               style="text-decoration: underline; color: #ffffff;"
                               href="<?php print site_url('privacy-policy') ?>">Privacy Policy</a>.</span>
                    </div>

                    <div class="mt-5  mb-4 d-flex justify-content-center mw-auth-register-have-account">
                        <a class="mx-1" href="{{site_url()}}auth/login">Already have an account?</a>
                        <a class="mx-1" href="{{site_url()}}auth/login">Log in here</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
