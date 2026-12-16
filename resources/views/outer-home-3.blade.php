@php
    $site = \App\Support\JetWebsite::content('home');
    $pageTitle = $site['home_seo'];
    $pageSummary = $site['home_pitch'];
@endphp
@extends('jet.public-shell')
@section('page')
@php
    $joinUrl = isLoggedIn() ? route(hasCentralAccess() ? 'central.console' : 'vendor.console') : (getAppSettings('enable_vendor_registration') ? route('auth.register') : route('auth.login'));
    $joinLabel = isLoggedIn() ? __tr('Open dashboard') : (getAppSettings('enable_vendor_registration') ? __tr('Get started') : __tr('Log in'));
@endphp
<main id="main">
    @include('jet.hero')
    <nav class="jet-quick wj-max" aria-label="{{ __tr('Explore the product') }}">
        @foreach([['examples','megaphone','Campaign examples'],['inbox','messages-square','Try the inbox'],['workflows','workflow','Automation'],['setup','phone','Connect a number']] as [$target,$symbol,$label])
            <a href="#{{ $target }}"><svg class="ji" aria-hidden="true"><use href="#j-{{ $symbol }}"/></svg>{{ __tr($label) }}</a>
        @endforeach
    </nav>
    @include('jet.examples')
    <section class="jet-demo wj-section" aria-labelledby="jetInboxTitle">
        <div class="wj-kicker">{{ __tr('Interactive demo') }}</div>
        <h2 id="jetInboxTitle">{{ $site['home_inbox_h'] }}</h2>
        <p>{{ $site['home_demo'] }}</p>
        @include('jet.inbox')
    </section>
    <section id="features" class="wj-max wj-section">
        <div class="wj-kicker">{{ __tr('Features') }}</div>
        <h2>{{ $site['home_features'] }}</h2>
        <div class="wj-feature-grid">
            @foreach([
             ['messages-square',$site['home_feature_1_title'], $site['home_feature_1_copy']],
             ['megaphone',$site['home_feature_2_title'], $site['home_feature_2_copy']],
             ['workflow',$site['home_feature_3_title'], $site['home_feature_3_copy']],
             ['contact-round',$site['home_feature_4_title'], $site['home_feature_4_copy']],
             ['panels-top-left',$site['home_feature_5_title'], $site['home_feature_5_copy']],
             ['chart-column',$site['home_feature_6_title'], $site['home_feature_6_copy']]
            ] as [$icon, $label, $copy])
            <article><span><svg class="ji"><use href="#j-{{ $icon }}"/></svg></span><h3>{{ $label }}</h3><p>{{ $copy }}</p></article>
            @endforeach
        </div>
    </section>
    @include('jet.workflows')
    @include('jet.plans')

    <section class="jet-safe wj-max" aria-labelledby="jetSafeTitle">
        <div>
            <div class="wj-kicker">{{ __tr('Responsible messaging') }}</div>
            <h2 id="jetSafeTitle">{{ $site['home_consent'] }}</h2>
            <p>{{ $site['home_consent_detail'] }}</p>
            <a class="jet-under" href="{{ route('jet.legal', ['policy' => 'messaging']) }}">{{ __tr('Read the messaging rules') }} <svg class="ji" aria-hidden="true"><use href="#j-arrow-up-right"/></svg></a>
        </div>
        <ul>
            @foreach([['contact-round',$site['home_safe_1_title'], $site['home_safe_1_copy']],['badge-check',$site['home_safe_2_title'], $site['home_safe_2_copy']],['message-circle',$site['home_safe_3_title'], $site['home_safe_3_copy']]] as [$symbol,$headline,$description])
                <li><svg class="ji" aria-hidden="true"><use href="#j-{{ $symbol }}"/></svg><div><h3>{{ $headline }}</h3><p>{{ $description }}</p></div></li>
            @endforeach
        </ul>
    </section>

    <section class="wj-section wj-max" id="faq">
        <div class="wj-kicker">{{ __tr('FAQ') }}</div>
        <h2>{{ $site['home_questions'] }}</h2>
        @foreach([
            [$site['home_faq_1_title'], $site['home_faq_1_copy']],
            [$site['home_faq_2_title'], $site['home_faq_2_copy']],
            [$site['home_faq_3_title'], $site['home_faq_3_copy']],
        [$site['home_faq_4_title'], $site['home_faq_4_copy']],
        [$site['home_faq_5_title'], $site['home_faq_5_copy']],
        [$site['home_faq_6_title'], $site['home_faq_6_copy']],
        [$site['home_faq_7_title'], $site['home_faq_7_copy']],
        [$site['home_faq_8_title'], $site['home_faq_8_copy']]
        ] as [$question,$answer])
            <details><summary>{{ $question }}<svg class="ji"><use href="#j-plus"/></svg></summary><p>{{ $answer }}</p></details>
        @endforeach
    </section>
    <section class="wj-max wj-home-end">
        <div><h2>{{ $site['home_cta'] }}</h2>
        <p>{{ $site['home_cta_detail'] }}</p></div>
        <div>
            <a href="{{ route('user.contact.form') }}">{{ __tr('Contact us') }}</a>
            <a class="wj-pill wj-lime" href="{{ $joinUrl }}">{{ $joinLabel }} <svg class="ji" aria-hidden="true"><use href="#j-arrow-right"/></svg></a>
        </div>
    </section>
</main>
@endsection
