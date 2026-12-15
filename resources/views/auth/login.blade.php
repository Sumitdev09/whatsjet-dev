@extends('layouts.app', ['class' => 'main-content-has-bg'])
@section('content')
<main class="wj-entry">
    <div class="wj-entry-form">
        <h1>{{ __tr('Welcome back') }}</h1>
        <p>{{ __tr('Log in to your') }} {{ getAppSettings('name') }} {{ __tr('workspace.') }}</p>
                @if (isDemo())
                    <div class="card-header text-center">
                        <button onclick="document.getElementById('lwLoginEmail').value='demosuperadmin';document.getElementById('lwLoginPassword').value='demopass12';" class="btn btn-sm btn-danger">{{  __tr('Demo Super Admin Login') }}</button>
                        <button onclick="document.getElementById('lwLoginEmail').value='testcompany';document.getElementById('lwLoginPassword').value='demopass12';" class="btn btn-sm btn-danger">{{  __tr('Demo Company Login') }}</button>
                    </div>
                @endif

                    <x-lw.form id="lwLoginForm" data-secured="true" :action="route('auth.login.process')">
                        <div class="form-group{{ $errors->has('email') ? ' has-danger' : '' }} mb-3">
                            <label for="lwLoginEmail">{{ __tr('Email, username or mobile number') }}</label>
                            <div class="input-group input-group-alternative">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fa fa-user-alt"></i></span>
                                </div>
                                <input id="lwLoginEmail" class="form-control{{ $errors->has('email') ? ' is-invalid' : '' }}" placeholder="{{ __tr('Enter your login ID') }}" type="text" name="email" value="" required autofocus autocomplete="email">
                            </div>
                            <h5><span class="text-light">{{__tr("For mobile, include the country code without a leading 0 or +.")}}</span></h5>
                        
                        </div>
                        <div class="form-group{{ $errors->has('password') ? ' has-danger' : '' }}">
                            <label for="lwLoginPassword">{{ __tr('Password') }}</label>
                            <div class="input-group input-group-alternative">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fa fa-lock"></i></span>
                                </div>
                                <input id="lwLoginPassword" class="form-control{{ $errors->has('password') ? ' is-invalid' : '' }}" name="password" placeholder="{{ __tr('Enter your password') }}" type="password" value="" required autocomplete="current-password">
                                <button type="button" class="wj-reveal" aria-label="{{ __tr('Show password') }}" aria-pressed="false" aria-controls="lwLoginPassword"><svg class="ji"><use href="#j-eye"/></svg></button>
                            </div>
                        </div>
                        <div class="custom-control custom-control-alternative custom-checkbox">
                            <input class="custom-control-input" name="remember" id="customCheckLogin" type="checkbox" {{ old('remember') ? 'checked' : '' }}>
                            <label class="custom-control-label" for="customCheckLogin">
                                <span class="text-light">{{ __tr('Remember me') }}</span>
                            </label>
                            @if (Route::has('auth.password.request'))
                            <a href="{{ route('auth.password.request') }}" class="text-light float-right">
                                <small>{{ __tr('Forgot password?') }}</small>
                            </a>
                            @endif
                        </div>
                        <div class="text-center">
                            <button type="submit" class="btn btn-success my-4 btn-lg btn-block">{{ __tr('Log in') }} <svg class="ji"><use href="#j-arrow-right"/></svg></button>
                        </div>
                    </x-lw.form>
                <div class="wj-access-links">
                    <!-- social login links -->
                    @if(getAppSettings('allow_google_login'))
                    <a href="<?= route('login.google') ?>" class="btn btn-google btn-user btn-block">
                        <i class="fab fa-google fa-fw"></i> <?= __tr('Continue with Google')  ?>
                    </a>
                    @endif
                    @if(getAppSettings('allow_facebook_login'))
                    <a href="<?= route('login.facebook') ?>" class="btn btn-facebook btn-user btn-block">
                        <i class="fab fa-facebook-f fa-fw"></i> <?= __tr('Continue with Facebook')  ?>
                    </a>
                    @endif
                    @if(getAppSettings('enable_vendor_registration'))
                        <p>{{ __tr('New here?') }} <a href="{{ route('auth.register') }}">{{ __tr('Create an account') }}</a></p>
                    @elseif(getAppSettings('message_for_disabled_registration'))
                        <a href="{{ route('auth.register') }}">{{ __tr('About registration') }}</a>
                    @endif
                </div>
    </div>
    <aside class="wj-art" aria-hidden="true">
        <div class="wj-orbit">
            <div class="wj-mini-chat">
                <div class="wj-customer"><img src="{{ asset('imgs/jet/avatar-0.jpg') }}" width="48" height="48" alt="">
                    <span><strong>Maya Patel</strong><small>{{ __tr('Online') }}</small></span>
                    <i class="fab fa-whatsapp"></i>
                </div>
                <div class="wj-hello">{{ __tr('Hi! Has my order shipped yet?') }}</div>
                <div class="wj-replied">{{ __tr('It’s on the way!') }} <svg class="ji"><use href="#j-check-check"/></svg></div>
                <div class="wj-typing"><i></i><i></i><i></i></div>
            </div>
            <div class="wj-fly"><svg class="ji"><use href="#j-send"/></svg></div>
            <div class="wj-assigned"><span><img src="{{ asset('imgs/jet/avatar-1.jpg') }}" width="31" height="31" alt=""><img src="{{ asset('imgs/jet/avatar-2.jpg') }}" width="31" height="31" alt=""></span>{{ __tr('Sales team') }} <svg class="ji"><use href="#j-circle-check"/></svg></div>
        </div>
        <h2>{{ __tr('One inbox for your whole team.') }}</h2>
        <p>{{ __tr('Manage customer chats, launch campaigns and keep every conversation moving.') }}</p>
    </aside>
</main>
@endsection
