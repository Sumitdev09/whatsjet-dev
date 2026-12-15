<!DOCTYPE html>
@php

    $appName = getAppSettings('name');
    $currentAppTheme = getUserAppTheme();
@endphp
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ $CURRENT_LOCALE_DIRECTION ?? '' }}"
    data-theme="{{ $currentAppTheme }}">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title> {{ (isset($title) and $title) ? ' - ' . $title : __tr('Welcome') }} - {{ $appName }}</title>
    <!-- Primary Meta Tags -->
    <meta name="title" content="{{ $appName }}" />
    <meta name="description" content="{{ getAppSettings('description') }}" />
    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="{{ $appName }}" />
    <meta property="og:url" content="{{ url('/') }}" />
    <meta property="og:title" content="{{ $appName }}" />
    <meta property="og:description" content="{{ getAppSettings('description') }}" />
    <meta property="og:image" content="{{ getAppSettings('logo_image_url') }}" />

    <!-- Twitter -->
    <meta property="twitter:card" content="summary_large_image" />
    <meta property="twitter:url" content="{{ url('/') }}" />
    <meta property="twitter:title" content="{{ $appName }}" />
    <meta property="twitter:description" content="{{ getAppSettings('description') }}" />
    <meta property="twitter:image" content="{{ getAppSettings('logo_image_url') }}" />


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
    <script defer src="{{ __yesset('dist/js/jet.js') }}"></script>
</head>
<body class="wj-public" id="page-top">
@include('jet.symbols')
@include('jet.public-nav')
@php
    $joinUrl = isLoggedIn() ? route('central.console') : (getAppSettings('enable_vendor_registration') ? route('auth.register') : route('auth.login'));
    $joinLabel = isLoggedIn() ? __tr('Open dashboard') : (getAppSettings('enable_vendor_registration') ? __tr('Get started') : __tr('Log in'));
@endphp
<main>
    <div class="wj-showcase">
        <header class="wj-hero">
            <div class="wj-eyebrow"><i class="fab fa-whatsapp"></i> {{ __tr('WhatsApp Business Platform') }}</div>
            <h1>{{ __tr('Every WhatsApp chat.') }}<br>{{ __tr('One team') }} <span>{{ __tr('inbox.') }}<svg viewBox="0 0 185 18" aria-hidden="true" preserveAspectRatio="none"><path d="M4 15Q74 -3 182 9Q110 4 18 17Z" fill="#92ec18"/></svg></span></h1>
            <p>{{ __tr('Bring conversations, campaigns and automated replies together in one workspace for your whole team.') }}</p>
            <div class="wj-actions">
                <a class="wj-pill wj-lime" href="{{ $joinUrl }}">{{ $joinLabel }} <svg class="ji"><use href="#j-arrow-right"/></svg></a>
                <a class="wj-pill wj-paper" href="#inbox"><svg class="ji"><use href="#j-mouse-pointer-click"/></svg>{{ __tr('Try the inbox') }}</a>
            </div>
        </header>
        @include('jet.inbox')
    </div>
    <section id="features" class="wj-max wj-section">
        <div class="wj-kicker">{{ __tr('Features') }}</div>
        <h2>{{ __tr('From first message to follow-up') }}</h2>
        <div class="wj-feature-grid">
            @foreach([
             ['messages-square','Shared inbox','Assign a chat to a teammate and keep the conversation history in view.'],
             ['megaphone','Campaigns','Schedule WhatsApp messages for specific groups and follow delivery as it happens.'],
             ['workflow','Automated replies','Build a bot flow, set working hours and hand off to a person when needed.'],
             ['contact-round','Contact groups','Import contacts, organize them with labels and add custom fields.'],
             ['panels-top-left','Message templates','Personalize approved templates with names, images and interactive buttons.'],
             ['chart-column','Message reports','Check delivery, review errors and see which messages are still in the queue.']
            ] as [$icon, $label, $copy])
            <article><span><svg class="ji"><use href="#j-{{ $icon }}"/></svg></span><h3>{{ __tr($label) }}</h3><p>{{ __tr($copy) }}</p></article>
            @endforeach
        </div>
    </section>
    <!-- pricing blocks -->
    <section class="lw-pricing-block-cards" id="pricing">
        <div class="wj-max wj-section">
            <div class="wj-kicker">{{ __tr('Pricing') }}</div>
            <h2>{{ __tr('Choose your plan') }}</h2>
            <!-- free plan  -->
            <div class="row justify-content-center">
                @php
                    $freePlanDetails = getFreePlan();
                    $freePlanStructure = getConfigFreePlan();
                    $paidPlans = getPaidPlans();
                    $planStructure = getConfigPaidPlans();
                @endphp

                @if ($freePlanDetails['enabled'])
                    <div class="col-sm-12 col-md-6 col-lg-4 col-xl-4 mb-4">
                        <div class="card border-0 text-center text-dark h-100">
                            <div class="card-header bg-transparent border-0">
                                <!-- title -->
                                <h4 class="mt-3">{{ $freePlanDetails['title'] }}</h4>
                                <!-- title -->
                            </div>
                            <hr class="my-3">
                            <div class="card-body">
                                <!--  pricing -->
                                <h3 class="price mb-4">{{ formatAmount(0, true, true) }}
                                    <span>{{ __tr('/ monthly') }}</span>
                                </h3>
                                <br>
                                <h3 class="price mb-4">
                                    {{ formatAmount(0, true, true) }}<span>{{ __tr('/ yearly') }}</span>
                                </h3>
                                <!--  /pricing -->

                                <small><a class="text-muted " target="_blank"
                                        href="https://business.whatsapp.com/products/platform-pricing">{{ __tr('+ WhatsApp Cloud Messaging Charges') }}
                                        <i class="fas fa-external-link-alt "></i></a></small>
                                <hr class="my-4">
                                <!-- features  -->
                                <ul class="p-0 m-0">
                                    @foreach ($freePlanStructure['features'] as $featureKey => $featureValue)
                                        @php
                                            $configFeatureValue = $featureValue;
                                            $featureValue = $freePlanDetails['features'][$featureKey];
                                        @endphp
                                        <li>
                                            @if (isset($featureValue['type']) and $featureValue['type'] == 'switch')
                                                @if (isset($featureValue['limit']) and $featureValue['limit'])
                                                    <i class="fa fa-check mr-3 text-success"></i>
                                                @else
                                                    <i class="fa fa-times mr-3 text-danger"></i>
                                                @endif
                                                {{ $configFeatureValue['description'] }}
                                            @else
                                                <strong>
                                                    @if (isset($featureValue['limit']) and $featureValue['limit'] < 0)
                                                        {{ __tr('Unlimited') }}
                                                    @elseif(isset($featureValue['limit']))
                                                        {{ __tr($featureValue['limit']) }}
                                                    @endif
                                                </strong>
                                                {{ $configFeatureValue['description'] }}
                                                {{ $configFeatureValue['limit_duration_title'] ?? '' }}
                                            @endif
                                        </li>
                                    @endforeach
                                </ul>
                                <!-- /features -->
                                <div class="pricing-price"><a class="wj-pill wj-dark" href="{{ $joinUrl }}">{{ $joinLabel }} <svg class="ji"><use href="#j-arrow-right"/></svg></a></div>
                            </div>
                        </div>
                    </div>
                    <!-- /free plan-->
                @endif
                <!-- paid plan -->
                @foreach ($planStructure as $planKey => $plan)
                    @php
                        $planId = $plan['id'];
                        $features = $plan['features'];
                        $savedPlan = $paidPlans[$planKey];
                        $charges = $savedPlan['charges'];
                        if (!$savedPlan['enabled']) {
                            continue;
                        }
                    @endphp
                    <div class="col-sm-12 col-md-6 col-lg-4 col-xl-4 mb-4">
                        <div class="card border-0 text-center text-dark h-100">
                            <div class="card-header border-0 bg-transparent">
                                <!-- title -->
                                <h4 class="mt-3">{{ $savedPlan['title'] ?? $plan['title'] }}
                                </h4>
                                <!-- /title -->
                            </div>
                            <hr class="my-3">
                            <div class="card-body">

                                <!--  pricing -->
                                @foreach ($charges as $itemKey => $itemValue)
                                    @php
                                        if (!$itemValue['enabled']) {
                                            continue;
                                        }
                                    @endphp
                                    <h2 class="price mb-3">
                                        {{ formatAmount($itemValue['charge'], true, true) }}<span>
                                            /{{ Arr::get($plan['charges'][$itemKey], 'title', '') }}</span></h2>
                                    <br>
                                @endforeach
                                <!--  /pricing -->

                                <small><a class="text-muted" target="_blank"
                                        href="https://business.whatsapp.com/products/platform-pricing">{{ __tr('+ WhatsApp Cloud Messaging Charges') }}
                                        <i class="fas fa-external-link-alt"></i></a></small>

                                <hr class="my-4">
                                <!-- features  -->
                                <ul class="p-0 m-0">
                                    @foreach ($plan['features'] as $featureKey => $featureValue)
                                        @php
                                            $configFeatureValue = $featureValue;
                                            $featureValue = $savedPlan['features'][$featureKey];
                                        @endphp
                                        <li>
                                            @if (isset($featureValue['type']) and $featureValue['type'] == 'switch')
                                                @if (isset($featureValue['limit']) and $featureValue['limit'])
                                                    <i class="fa fa-check mr-3 text-success"></i>
                                                @else
                                                    <i class="fa fa-times mr-3 text-danger"></i>
                                                @endif
                                                {{ $configFeatureValue['description'] }}
                                            @else
                                                <strong>
                                                    @if (isset($featureValue['limit']) and $featureValue['limit'] < 0)
                                                        {{ __tr('Unlimited') }}
                                                    @elseif(isset($featureValue['limit']))
                                                        {{ __tr($featureValue['limit']) }}
                                                    @endif
                                                </strong>
                                                {{ $configFeatureValue['description'] }}
                                                {{ $configFeatureValue['limit_duration_title'] ?? '' }}
                                            @endif
                                        </li>
                                    @endforeach
                                </ul>
                                <!-- /features  -->
                                <div class="pricing-price"><a class="wj-pill wj-dark" href="{{ $joinUrl }}">{{ $joinLabel }} <svg class="ji"><use href="#j-arrow-right"/></svg></a></div>
                            </div>

                        </div>
                    </div>
                @endforeach
                <!-- /paid plan  -->
            </div>
        </div>
    </section>
    <!-- /pricing blocks -->

    <section class="wj-section wj-max" id="faq">
        <div class="wj-kicker">{{ __tr('FAQ') }}</div>
        <h2>{{ __tr('Common questions') }}</h2>
        @foreach([
            ['How do I get started?', 'Create an account, then open Settings and choose WhatsApp Setup to connect your business number.'],
            ['Can my team reply from one number?', 'Yes. Invite team members, choose their permissions and assign conversations from your shared inbox.'],
            ['How do campaigns work?', 'Choose contacts who have opted in, select an approved WhatsApp template and send it now or schedule it for later.'],
            ['Are WhatsApp messaging charges included?', 'Meta charges for WhatsApp Business Platform messages separately. The links in each plan explain the current rates.']
        ] as [$question,$answer])
            <details><summary>{{ __tr($question) }}<svg class="ji"><use href="#j-plus"/></svg></summary><p>{{ __tr($answer) }}</p></details>
        @endforeach
    </section>
</main>
<footer class="wj-public-footer">
    <div class="wj-max"><a href="#page-top">@include('jet.brand')</a><small>© {{ date('Y') }} {{ $appName }}</small>
    <a href="{{ route('user.contact.form') }}">{{ __tr('Contact') }}</a><a href="{{ $joinUrl }}">{{ $joinLabel }} ↗</a></div>
</footer>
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
