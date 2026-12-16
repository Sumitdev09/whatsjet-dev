<!DOCTYPE html>
@php

    $appName = getAppSettings('name');
    $currentAppTheme = getUserAppTheme();
    $documentTitle = ($pageTitle ?? __tr('WhatsApp marketing for businesses')) . ' | ' . $appName;
    $pageSummary = $pageSummary ?? __tr('Plan WhatsApp campaigns, organize your contacts and share conversations with your team in one inbox.');
@endphp
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ $CURRENT_LOCALE_DIRECTION ?? '' }}"
    data-theme="{{ $currentAppTheme }}">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $documentTitle }}</title>
    <meta name="description" content="{{ $pageSummary }}">
    <link rel="canonical" href="{{ url()->current() }}">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="{{ $documentTitle }}">
    <meta property="og:description" content="{{ $pageSummary }}">
    <meta property="og:image" content="{{ getAppSettings('logo_image_url') }}">
    <meta name="twitter:card" content="summary">
    <meta name="twitter:title" content="{{ $documentTitle }}">
    <meta name="twitter:description" content="{{ $pageSummary }}">
    <meta name="twitter:image" content="{{ getAppSettings('logo_image_url') }}">
    <!-- Light Theme Favicon -->
    <link href="{{ getAppSettings('favicon_image_url') == asset('imgs/favicon.png') ? asset('imgs/jet/mark.svg') : getAppSettings('favicon_image_url') }}" rel="icon" media="(prefers-color-scheme: light)">

    <!-- Dark Theme Favicon -->
    <link href="{{ getAppSettings('dark_theme_favicon_image_url') == asset('imgs/favicon.png') ? asset('imgs/jet/mark.svg') : getAppSettings('dark_theme_favicon_image_url') }}" rel="icon"
        media="(prefers-color-scheme: dark)">

    {!! __yesset([
        'static-assets/packages/fontawesome/css/all.css',
        'static-assets/packages/bootstrap-icons/font/bootstrap-icons.css',
    ]) !!}
    <link rel="preload" href="{{ asset('static-assets/packages/fontawesome/webfonts/fa-solid-900.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="{{ __yesset('dist/css/interface-fonts.css') }}">
    <!-- /App Theme Change -->
    <link rel="stylesheet" href="{{ __yesset('dist/css/app-theme.css') }}">
    <link rel="stylesheet" href="{{ __yesset('dist/css/jet.css') }}">
    <link rel="stylesheet" href="{{ __yesset('dist/css/jet-home.css') }}">
    <link rel="stylesheet" href="{{ __yesset('dist/css/jet-public.css') }}">
    <script defer src="{{ __yesset('dist/js/jet-public.js') }}"></script>
    <script defer src="{{ __yesset('dist/js/jet.js') }}"></script>
</head>
<body class="wj-public" id="page-top">
@include('jet.symbols')
<a class="jet-skip" href="#main">{{ __tr('Skip to content') }}</a>
@include('jet.public-nav')
@yield('page')
@include('jet.footer')
    <script>
        (function() {
            'use strict';
            window.__pbkey = {!! json_encode(str_replace(["\r", "\n"], '', config('__tech.form_encryption.default_rsa_public_key'))) !!};
            window.appConfig = {
                debug: "{{ config('app.debug') }}",
                csrf_token: "{{ csrf_token() }}",
                locale: '{{ app()->getLocale() }}',
            }
        })();
    </script>
    {!! __yesset([
        'dist/js/common-vendorlibs.js',
        'dist/js/vendorlibs.js',
        'dist/packages/bootstrap/js/bootstrap.bundle.min.js',
        'dist/js/jsware.js',
    ]) !!}
    {!! getAppSettings('page_footer_code_all') !!}
    @if (isLoggedIn())
        {!! getAppSettings('page_footer_code_logged_user_only') !!}
    @endif
</body>

</html>
