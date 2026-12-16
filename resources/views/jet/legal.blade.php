@php
    $documents = \App\Support\JetWebsite::policies();
    $doc = request()->route('policy');
    abort_if($doc && !isset($documents[$doc]), 404);
    $site = \App\Support\JetWebsite::content($doc);
    $pageTitle = $doc ? $site[$doc.'_title'] : $site['legal_heading'];
    $pageSummary = $doc ? $site[$doc.'_summary'] : $site['legal_intro'];
    $contactUrl = route('user.contact.form', ['topic'=>$doc ?: 'support']);
    $additional = match ($doc) {
        'privacy' => ['privacy_policy'=>'Account privacy policy'],
        'terms' => ['user_terms'=>'User terms','vendor_terms'=>'Vendor terms'],
        default => [],
    };
@endphp
@extends('jet.public-shell')
@section('page')
<main class="jet-legal" id="main" lang="en">
    <div class="jet-legal-head">
        <div class="wj-max">
            <a href="{{ $doc ? route('jet.legal') : url('/') }}"><svg class="ji" aria-hidden="true"><use href="#j-arrow-left"/></svg>{{ $doc ? $site['legal_heading'] : __tr('Home') }}</a>
            <h1>{{ $pageTitle }}</h1>
            <p>{{ $pageSummary }}</p>
            <div class="jet-date">{{ __tr('Last updated') }} <time datetime="{{ $site['updated'] }}">{{ $site['updated'] }}</time></div>
        </div>
    </div>
    <div class="wj-max jet-legal-body">
        @if(!$doc)
            <div class="jet-docs">
                @foreach($documents as $slug=>$info)
                    <a href="{{ route('jet.legal', ['policy'=>$slug]) }}">
                        <svg class="ji" aria-hidden="true"><use href="#j-{{ $info['icon'] }}"/></svg>
                        <h2>{{ $site[$slug.'_title'] }} <svg class="ji" aria-hidden="true"><use href="#j-arrow-up-right"/></svg></h2>
                        <p>{{ $site[$slug.'_summary'] }}</p>
                    </a>
                @endforeach
            </div>
        @else
            <div class="jet-reader">
                <article class="jet-article">
                    @foreach(preg_split('/\R\h*\R/u', trim($site[$doc.'_body'])) as $block)
                        @php
                            $lines = preg_split('/\R/u', trim($block));
                        @endphp
                        @foreach ($lines as $line)
                            @if(str_starts_with($line, '## '))
                                <h2>{{ substr($line, 3) }}</h2>
                            @elseif(trim($line) !== '')
                                <p>{{ $line }}</p>
                            @endif
                        @endforeach
                    @endforeach
                    @if($doc === 'cookies')
                        <button hidden type="button" class="wj-pill wj-dark" data-jet-preferences>{{ __tr('Cookie settings') }}</button>
                    @elseif($doc === 'payments')
                        <a class="jet-under" href="{{ url('/#pricing') }}">{{ __tr('Compare plans') }}</a>
                    @elseif($doc === 'messaging')
                        <a class="jet-under" href="https://business.whatsapp.com/policy" target="_blank" rel="noopener noreferrer">{{ __tr('WhatsApp Business Messaging Policy') }} ↗</a>
                    @endif
                    @foreach ($additional as $key=>$label)
                        @if(getAppSettings($key))
                            <p class="jet-supplement"><a class="jet-under" href="{{ route('app.terms_and_policies', ['contentName'=>$key]) }}">{{ __tr($label) }} ↗</a></p>
                        @endif
                    @endforeach
                </article>
                <nav class="jet-doc-nav" aria-label="{{ __tr('Policies') }}">
                    @foreach($documents as $slug=>$info)
                        <a href="{{ route('jet.legal', ['policy'=>$slug]) }}" @if($slug === $doc) aria-current="page" @endif>
                            <svg class="ji" aria-hidden="true"><use href="#j-{{ $info['icon'] }}"/></svg>{{ $site[$slug.'_title'] }}
                        </a>
                    @endforeach
                </nav>
            </div>
        @endif
        <section class="jet-help" aria-labelledby="jetContactName">
            <div>
                <h2 id="jetContactName">{{ $site['operator'] ?: getAppSettings('name') }}</h2>
                @if($site['address'])<p>{{ $site['address'] }}</p>@endif
                @if($site['grievance'])<p>{{ __tr('Grievance contact') }} · {{ $site['grievance'] }}</p>@endif
                @if($site['support_phone'])<p>{{ $site['support_phone'] }}</p>@endif
                @foreach(['support_email'=>'Support', 'privacy_email'=>'Privacy'] as $key=>$label)
                    @if($site[$key])<p>{{ __tr($label) }} · <a href="mailto:{{ $site[$key] }}">{{ $site[$key] }}</a></p>@endif
                @endforeach
                <p>{{ __tr('For help, use our contact form. Keep passwords and payment credentials private.') }}</p>
            </div>
            <a class="wj-pill wj-lime" href="{{ $contactUrl }}">{{ __tr('Contact us') }} <svg class="ji" aria-hidden="true"><use href="#j-arrow-right"/></svg></a>
        </section>
    </div>
</main>
@endsection
