@php
$wjCanJoin = getAppSettings('enable_vendor_registration') || getAppSettings('message_for_disabled_registration');
@endphp
<nav class="wj-public-nav" aria-label="{{ __tr('Main navigation') }}">
    <div class="wj-max">
        <a href="{{ url('/') }}" class="wj-home-link">@include('jet.brand')</a>
        <div class="wj-doors">
            @if(isLoggedIn())
                <a class="wj-pill wj-dark" href="{{ route(hasCentralAccess() ? 'central.console' : 'vendor.console') }}">{{ __tr('Dashboard') }} <svg class="ji"><use href="#j-arrow-up-right"/></svg></a>
            @else
                @if(!request()->routeIs('auth.login'))
                    <a class="wj-sign" href="{{ route('auth.login') }}">{{ __tr('Log in') }}</a>
                @endif
                @if($wjCanJoin && !request()->routeIs('auth.register'))
                    <a class="wj-pill wj-dark" href="{{ route('auth.register') }}">{{ __tr('Get started') }} <svg class="ji"><use href="#j-arrow-up-right"/></svg></a>
                @endif
            @endif
            <button id="wjHamburger" aria-label="{{ __tr('Menu') }}" aria-expanded="false" aria-controls="wjPublicMenu" type="button"><svg class="ji"><use href="#j-menu"/></svg></button>
        </div>
        <ul class="wj-menu" id="wjPublicMenu">
            <li><a href="{{ url('/#features') }}">{{ __tr('Features') }}</a></li>
            <li><a href="{{ url('/#workflows') }}">{{ __tr('How it works') }}</a></li>
            <li><a href="{{ url('/#pricing') }}">{{ __tr('Pricing') }}</a></li>
            <li><a href="{{ url('/#faq') }}">{{ __tr('FAQ') }}</a></li>
            <li><a href="{{ route('user.contact.form') }}">{{ __tr('Contact') }}</a></li>
            <li class="wj-pages">@include('layouts.navbars.navs.pages-menu-partial')</li>
            @include('layouts.navbars.locale-menu')
            @if(getAppSettings('allow_to_change_theme'))
                @include('layouts.navbars.app-theme')
            @endif
            <li hidden></li>
        </ul>
    </div>
</nav>
