<div>

    <style>
        .mw-signin-with-google {
            background: #000000;
            color: #fff;
            padding: 10px 15px;
            border-radius: 100%;
            font-size: 14px;
            font-weight: 500;
            text-decoration: none;
            display: inline-block;
            margin: 0 5px;
        }
    </style>

    <div class="mw-saas-login-form mw-saas-login-form-background d-flex align-items-center justify-content-center"
         style="background-image: url('<?php print template_url(); ?>auth/img/mw-login-process-bg.jpg');">
        <div class="container">
            <div class="col-xl-4 col-lg-6 col-md-10 col-12 mx-auto">

                <form method="post" id="user_login" class="clearfix" action="#">

                    @include('panel::user.livewire.auth.brand')

                    @error('error')
                    <div class="px-lg-4 text-center px-0">
                        <span class="text-danger">{{ $message }}</span>
                    </div>
                    @enderror

                    <div class="px-lg-4 px-0">
                        <label for="exampleInputEmail1" class="form-label mb-0"></label>
                        <div class="mw-login-process-placeholder-wrapper position-relative">
                            <input required type="email" wire:model.lazy="email"
                                   class="form-control @error('email') is-invalid @enderror" id="exampleInputEmail1"
                                   aria-describedby="emailHelp">
                            <span class="mw-login-process-placeholder"><?php _e("Email"); ?></span>
                        </div>
                        @error('email')
                        <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="px-lg-4 px-0">
                        <label for="exampleInputPassword1" class="form-label mb-0"></label>
                        <div class="mw-login-process-placeholder-wrapper position-relative">
                            <input required type="password" wire:model.lazy="password" wire:keydown.enter="login"
                                   class="form-control @error('password') is-invalid @enderror"
                                   id="exampleInputPassword1">
                            <span class="mw-login-process-placeholder"><?php _e("Password"); ?></span>
                        </div>
                        @error('password')
                        <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    @include('panel::user.livewire.auth.captcha')

                    <div class="d-flex justify-content-center mt-4">
                        <button type="button" wire:click="login" class="btn btn-primary">
                                <span wire:loading wire:target="login">
                                    <span class="spinner-border spinner-border-sm text-primary" role="status"></span>
                                    Login...
                                </span>
                            <span wire:loading.remove wire:target="login">
                                    Login
                                </span>
                        </button>
                    </div>

                    <div class="social-login">
                        <div class="mt-4 text-center">
                            <div class="text-white text-sm">
                                <a href="<?php print api_link('user_social_login?provider=google&redirect=' . site_url('projects')) ?>"
                                   class="mw-signin-with-google">
                                   Login with <i class="fa fa-google text-white"></i>
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="my-4 mb-4 d-flex justify-content-center">
                        <a class="mx-2" href="{{site_url()}}auth/register">Sign Up</a>
                        <a class="mx-2" href="{{site_url()}}auth/forgot-password">Forgot Password</a>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>
