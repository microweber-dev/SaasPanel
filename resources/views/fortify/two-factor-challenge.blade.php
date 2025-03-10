@extends('panel::livewire.auth.layout')

@section('content')
    <div class="mw-saas-login-form mw-saas-login-form-background d-flex align-items-center justify-content-center"
         style="background-image: url('<?php print template_url(); ?>auth/img/mw-login-process-bg.jpg');">
        <div class="container">
            <div class="col-xl-4 col-lg-6 col-md-10 col-12 mx-auto">

                <div id="user_two_factor_holder">
                    <div>

                        <form method="POST" action="{{ route('two-factor.login') }}">

                            <h3 class="text-center text-white">
                                Two Factor Challenge
                            </h3>

                            <p class="text-center text-white">
                                Please confirm access to your account by entering the authentication code provided by
                                your authenticator application.

                                {{--  <br />
                                 Please confirm access to your account by entering one of your emergency recovery codes.
                                  --}}
                                <br/>
                                <br/>
                            </p>

                            @csrf

                            <div>
                                <label class="text-white">Code</label>
                                <input class="form-control" type="text" name="code" autofocus
                                       autocomplete="one-time-code"/>
                            </div>

                            {{--   <div class="mb-3">
                                   <label value="{{ __('Recovery Code') }}" />
                                   <input class="{{ $errors->has('recovery_code') ? 'is-invalid' : '' }}" type="text" name="recovery_code" autocomplete="one-time-code" />

                               </div>
                       --}}
                            <div class="d-flex justify-content-center mt-4">
                                {{--  <button type="button" class="btn btn-outline-secondary">
                                      {{ __('Use a recovery code') }}
                                  </button>

                                  <button type="button" class="btn btn-outline-secondary">
                                      {{ __('Use an authentication code') }}
                                  </button>--}}

                                <button class="btn btn-outline-primary btn-block" type="submit">
                                    {{ __('Log in') }}
                                </button>

                            </div>
                        </form>
                    </div>
                </div>
            </div>
@endsection
