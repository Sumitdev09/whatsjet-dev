@php
    $publicBusiness = $site['operator'] ?: $appName;
@endphp
<footer class="jet-footer">
    <div class="wj-max">
        <div class="jet-columns">
            <div class="jet-brand-zone">
                <a class="wj-home-link" href="{{ url('/') }}">@include('jet.brand')</a>
                <p>{{ $site['footer_note'] }}</p>
                <a class="jet-under" href="{{ route('user.contact.form') }}">{{ __tr('Contact us') }} <svg class="ji" aria-hidden="true"><use href="#j-arrow-up-right"/></svg></a>
                @if($site['support_email'])
                    <a href="mailto:{{ $site['support_email'] }}">{{ $site['support_email'] }}</a>
                @endif
            </div>
            <div>
                <h2>{{ __tr('Product') }}</h2>
                @foreach (['examples'=>'Campaign examples','inbox'=>'Interactive inbox','features'=>'Features','workflows'=>'How it works','pricing'=>'Pricing','faq'=>'FAQ'] as $anchor=>$name)
                    <a href="{{ url('/#'.$anchor) }}">{{ __tr($name) }}</a>
                @endforeach
            </div>
            @foreach (['Billing and help'=>['payments','refunds','delivery','support'], 'Legal and privacy'=>['privacy','terms','cookies','messaging','deletion']] as $heading=>$pages)
                <div>
                    <h2>{{ __tr($heading) }}</h2>
                    @foreach($pages as $slug)
                        <a href="{{ route('jet.legal', ['policy'=>$slug]) }}">{{ $site[$slug.'_title'] }}</a>
                    @endforeach
                    @if($loop->first)
                        <a href="{{ route('jet.legal') }}">{{ __tr('All policies') }}</a>
                    @else
                        <button type="button" data-jet-preferences hidden>{{ __tr('Cookie settings') }}</button>
                    @endif
                </div>
            @endforeach
        </div>
        <div class="jet-fine">
            <span>© {{ date('Y') }} {{ $publicBusiness }}</span>
            <span>{{ __tr('WhatsApp is a trademark of WhatsApp LLC. This service is independent of Meta.') }}</span>
            <a href="#page-top">{{ __tr('Back to top') }} ↑</a>
        </div>
    </div>
    @include('jet.credit')
</footer>
<dialog class="jet-choices" id="jetChoices" aria-labelledby="jetChoiceHeading" aria-describedby="jetCookieInfo">
    <button class="jet-dismiss" type="button" aria-label="{{ __tr('Close') }}"><svg class="ji" aria-hidden="true"><use href="#j-x"/></svg></button>
    <h2 id="jetChoiceHeading">{{ __tr('Cookie settings') }}</h2>
    <p id="jetCookieInfo">{{ __tr('Choose what this browser remembers. You can change this anytime in the footer.') }} <a href="{{ route('jet.legal', ['policy'=>'cookies']) }}">{{ __tr('Cookie policy') }}</a></p>
    <div><strong>{{ __tr('Essential') }}</strong><span>{{ __tr('Always on') }}</span></div>
    <p>{{ __tr('Keeps your session active, protects forms and remembers this choice.') }}</p>
    <label for="jetRemember"><strong>{{ __tr('Remember preferences') }}</strong><input id="jetRemember" type="checkbox"></label>
    <p>{{ __tr('Save the pricing period you viewed and the desktop sidebar position on this browser.') }}</p>
    <div class="jet-choice-buttons">
        <button class="wj-pill wj-paper" data-choice="essential" type="button">{{ __tr('Essential only') }}</button>
        <button class="wj-pill wj-dark" data-choice="save" type="button">{{ __tr('Save choice') }}</button>
    </div>
    <p role="alert" id="jetBlocked" hidden>{{ __tr('Your browser blocked storage. Allow site storage to save a choice.') }}</p>
</dialog>
<div class="jet-saved" role="status" hidden>{{ __tr('Cookie settings saved') }}</div>
