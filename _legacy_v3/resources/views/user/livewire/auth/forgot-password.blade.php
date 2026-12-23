<div>

    <div class="mw-saas-login-form mw-saas-login-form-background d-flex align-items-center justify-content-center"
         style="background-image: url('<?php print template_url(); ?>auth/img/mw-login-process-bg.jpg');">
        <div class="container">
            <div class="col-xl-4 col-lg-6 col-md-10 col-12 mx-auto">

                <form>

                    @include('panel::user.livewire.auth.brand')

                    @if($this->success)
                    <div class="px-lg-4 px-0">
                        <span class="text-success">{{ $this->success }}</span>
                    </div>
                    @endif

                    <div @if($this->success) style="display: none" @endif >

                        <div class="text-center">
                            <h4 class="text-white mt-5 mb-4">Password reset</h4>
                            <p class=" text-white" style="font-size: 14px; font-weight: 300;">Please enter your 
                                login email address,
                                <br>
                                and we will send you a recovery link.</p>
                        </div>

                        @error('error')
                        <div class="px-lg-4 px-0">
                            <span class="text-danger">{{ $message }}</span>
                        </div>
                        @enderror

                        <div class="px-lg-4 px-0">
                            <label for="exampleInputEmail1" class="form-label mb-0"></label>
                            <div class="mw-login-process-placeholder-wrapper position-relative">
                                <input required autocomplete="on" type="email" wire:keydown.enter="send" wire:model.lazy="email" class="form-control @error('email') is-invalid @enderror" id="exampleInputEmail1"
                                       aria-describedby="emailHelp">
                                <span class="mw-login-process-placeholder">Email address</span>
                            </div>
                            @error('email')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        @include('panel::user.livewire.auth.captcha')

                        <div class="d-flex justify-content-center mb-3 mt-4">
                            <button type="button" wire:click="send" class="btn btn-primary">

                                <span wire:loading wire:target="send">
                                <span class="spinner-border spinner-border-sm text-primary" role="status"></span>
                                Submit...
                                </span>

                                <span wire:loading.remove wire:target="send">
                                    Submit
                                </span>

                            </button>
                        </div>

                        <div class="my-4 d-flex justify-content-center">
                            <a class="mx-2" href="{{site_url()}}auth/login">Back to login</a>
                            <a class="mx-2" href="{{site_url()}}auth/register">Sign Up</a>
                        </div>
                    </div>

                </form>

            </div>
        </div>
    </div>
</div>
