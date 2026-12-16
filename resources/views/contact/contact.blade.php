@php

    $site = \App\Support\JetWebsite::content();
    $planSubject = '';
    $topic = request()->query('topic');
    if (is_string($topic) && isset(\App\Support\JetWebsite::policies()[$topic])) {
        $planSubject = $site[$topic . '_subject'];
    }
    $requestedPlan = request()->query('plan');
    $requestedCycle = request()->query('cycle');
    if (is_string($requestedPlan) && in_array($requestedCycle, ['monthly', 'yearly'], true)) {
        $selectedPlan = getPaidPlans()[$requestedPlan] ?? null;
        if (!empty($selectedPlan['enabled']) && !empty($selectedPlan['charges'][$requestedCycle]['enabled'])) {
            $planSubject = __tr('Subscription enquiry') . ' — ' . $selectedPlan['title'] . ' (' . __tr($requestedCycle) . ')';
        }
    }
    $publicDetails = getAppSettings('contact_details');
@endphp
@extends('layouts.app', ['title' => __tr('Contact us'), 'class' => 'wj-contact-page'])

@push('head')
    <link rel="stylesheet" href="{{ __yesset('dist/css/jet-contact.css') }}">
@endpush

@section('content')
<main class="wj-contact" id="pageTop">
    <div class="wj-contact-layout">
        <header class="wj-contact-intro">
            <div class="wj-contact-heading">
                <div class="wj-contact-kicker"><svg class="ji" aria-hidden="true"><use href="#j-headset"/></svg>{{ __tr('Contact us') }}</div>
                <svg class="wj-contact-flight" viewBox="0 0 228 132" fill="none" aria-hidden="true">
                    <defs>
                        <linearGradient id="foldTop" x1="115" y1="50" x2="194" y2="10" gradientUnits="userSpaceOnUse">
                            <stop stop-color="#79e51d"/><stop offset="1" stop-color="#c3ff54"/>
                        </linearGradient>
                        <linearGradient id="foldSide" x1="156" y1="38" x2="205" y2="79" gradientUnits="userSpaceOnUse">
                            <stop stop-color="#4bd642"/><stop offset="1" stop-color="#069752"/>
                        </linearGradient>
                    </defs>
                    <path d="M5 89C41 75 87 114 75 122C59 133 39 84 87 85C112 85 121 81 135 67" stroke="currentColor" stroke-width="1.9" stroke-dasharray="4 6" stroke-linecap="round"/>
                    <path d="M104 39 209 7 145 57Z" fill="url(#foldTop)"/>
                    <path d="M145 57 209 7 153 86Z" fill="#0a8641"/>
                    <path d="M153 86 157 63 177 68Z" fill="#0b4331"/>
                    <path d="M157 63 209 7 190 87Z" fill="url(#foldSide)"/>
                    <path d="M99 9 101.8 16.2 109 19 101.8 21.8 99 29 96.2 21.8 89 19 96.2 16.2Z" fill="#71da2c"/>
                    <path d="M211 80 213 86 219 88 213 90 211 96 209 90 203 88 209 86Z" fill="#23ae60"/>
                </svg>
                <h1>{{ __tr('How can we') }} <span>{{ __tr('help you?') }}</span></h1>
            </div>
            <p>{{ __tr('Have a question about plans, setting up WhatsApp or managing your workspace? Our team can help.') }}</p>
            @if ($publicDetails || $site['support_email'] || $site['support_phone'])
                <div class="wj-contact-details">
                    @if ($publicDetails)
                        <div class="lw-ws-pre-line">{!! $publicDetails !!}</div>
                    @endif
                    @if ($site['support_email'])
                        <a href="mailto:{{ $site['support_email'] }}"><svg class="ji" aria-hidden="true"><use href="#j-mail"/></svg>{{ $site['support_email'] }}</a>
                    @endif
                    @if ($site['support_phone'])
                        <span><svg class="ji" aria-hidden="true"><use href="#j-phone"/></svg>{{ $site['support_phone'] }}</span>
                    @endif
                </div>
            @endif
        </header>
        <section class="wj-message-card" aria-labelledby="wjContactTitle">
            <h2 id="wjContactTitle">{{ __tr('Send a message') }}</h2>
            <p>{{ __tr('We’ll reply to the email address you provide.') }}</p>
            <form class="lw-ajax-form lw-form" id="lwContactMailForm" method="post" action="{{ route('user.contact.process') }}" data-show-processing="true">
                @csrf
                <div class="wj-contact-pair">
                    <div class="form-group">
                        <label for="floatingFullName">{{ __tr('Full name') }}</label>
                        <div class="input-group">
                            <svg class="ji" aria-hidden="true"><use href="#j-user-round"/></svg>
                            <input class="form-control" id="floatingFullName" type="text" name="full_name" autocomplete="name" minlength="2" maxlength="100" placeholder="{{ __tr('Your name') }}" value="{{ old('full_name') }}" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="floatingInput">{{ __tr('Email address') }}</label>
                        <div class="input-group">
                            <svg class="ji" aria-hidden="true"><use href="#j-mail"/></svg>
                            <input class="form-control" id="floatingInput" type="email" name="email" dir="ltr" autocomplete="email" placeholder="you@example.com" value="{{ old('email') }}" required>
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <label for="floatingSubject">{{ __tr('Subject') }}</label>
                    <div class="input-group">
                        <svg class="ji" aria-hidden="true"><use href="#j-tag"/></svg>
                        <input class="form-control" id="floatingSubject" type="text" name="subject" minlength="2" maxlength="100" placeholder="{{ __tr('What’s this about?') }}" value="{{ old('subject', $planSubject) }}" required>
                    </div>
                </div>
                <div class="form-group">
                    <label for="floatingTextarea">{{ __tr('Message') }}</label>
                    <textarea class="form-control" id="floatingTextarea" rows="4" name="message" minlength="5" placeholder="{{ __tr('Tell us a little more…') }}" required>{{ old('message') }}</textarea>
                </div>
                @if(getAppSettings('enable_recaptcha'))
                    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
                    <div class="g-recaptcha" data-sitekey="{{ getAppSettings('recaptcha_site_key') }}" data-size="compact"></div>
                @endif
                <button class="wj-pill wj-lime" type="submit">{{ __tr('Send message') }} <svg class="ji" aria-hidden="true"><use href="#j-send"/></svg></button>
                <div class="wj-contact-privacy">
                    <svg class="ji" aria-hidden="true"><use href="#j-shield-check"/></svg>
                    <span>{{ __tr('See how we handle your data in our') }} <a href="{{ route('jet.legal', ['policy'=>'privacy']) }}">{{ __tr('privacy policy') }}</a>.</span>
                </div>
            </form>
        </section>
        <nav class="wj-contact-links" aria-label="{{ __tr('Quick links') }}">
            @foreach ([
                ['circle-help', __tr('Frequently asked questions'), url('/#faq')],
                ['credit-card', __tr('Plans and pricing'), url('/#pricing')],
                ['file-text', __tr('Policies and support'), route('jet.legal')],
            ] as [$icon, $label, $href])
                <a href="{{ $href }}">
                    <span><svg class="ji" aria-hidden="true"><use href="#j-{{ $icon }}"/></svg></span>
                    {{ $label }}
                    <svg class="ji" aria-hidden="true"><use href="#j-arrow-up-right"/></svg>
                </a>
            @endforeach
        </nav>
    </div>
</main>
<footer class="wj-contact-footer">@include('jet.credit')</footer>
@endsection
