@php
$threads = [
    ['Maya Patel', '10:24', 'Orders', 'Hi! Has my order shipped yet?', 'Hi Maya! Your order left our warehouse this morning.', 'Great! Can you send the tracking link?', 'Of course. I’ll send it right here.', true],
    ['James Wilson', '10:21', 'Sales', 'Do you have the olive green bag?', 'Yes, the olive weekender is back in stock.', 'Perfect. Can I pick it up today?', 'We can have it ready by 3 PM.', false],
    ['Aisha Khan', '10:16', 'Support', 'Can you help with a return?', 'Happy to help. Do you have your order number?', 'Yes, it’s #1482.', 'Thanks! I’ll email your return label.', true],
    ['Leo Martin', '09:58', 'Orders', 'Can I update my address?', 'Yes, your order is still being packed.', 'Thanks! I’ll send the address now.', 'I’ll confirm once it’s updated.', false],
    ['Ellie Rose', '09:46', 'Sales', 'Is gift wrapping available?', 'Yes, we have two styles of wrapping paper.', 'I’d love the blue one.', 'Great choice. I’ll add that to your order.', false],
    ['Noah Silva', '09:32', 'Support', 'What time do you open?', 'Our store opens at 10 AM.', 'Are you open on Sundays?', 'Yes, from 10 AM to 4 PM.', true]
];
@endphp
<section id="inbox" class="wj-preview" aria-label="{{ __tr('Sample inbox') }}">
    <aside class="wj-rail" aria-hidden="true">
        <img loading="lazy" src="{{ getAppSettings(getUserAppTheme() === 'dark' ? 'dark_theme_small_logo_image_url' : 'small_logo_image_url') }}" width="34" height="34" alt="">
        @foreach(['layout-dashboard','messages-square','users','megaphone','bot','chart-column','settings'] as $ico)
            <span @class(['current' => $ico === 'messages-square'])><svg class="ji"><use href="#j-{{ $ico }}"/></svg></span>
        @endforeach
    </aside>
    <div class="wj-desk">
        <div class="wj-desk-head">
            <strong>{{ __tr('Messages') }}</strong>
            <span class="wj-demo-tag">{{ __tr('Interactive preview') }}</span>
            <a href="{{ $joinUrl }}" class="wj-pill wj-lime"><svg class="ji"><use href="#j-square-pen"/></svg>{{ $joinLabel }}</a>
        </div>
        <div class="wj-work">
            <div class="wj-folders">
                @foreach([['inbox','All inbox',6],['circle-dot','Unread',3],['tag','Sales',2],['headset','Support',2],['send','Orders',2]] as $filter)
                    <button class="wj-filter" data-filter="{{ $filter[1] }}" aria-pressed="{{ $loop->first ? 'true' : 'false' }}" type="button"><svg class="ji"><use href="#j-{{ $filter[0] }}"/></svg>{{ __tr($filter[1]) }}<span>{{ $filter[2] }}</span></button>
                @endforeach
            </div>
            <div class="wj-threads">
                <label class="wj-find"><svg class="ji"><use href="#j-search"/></svg><input type="search" placeholder="{{ __tr('Search conversations') }}" aria-label="{{ __tr('Search conversations') }}"></label>
                @foreach($threads as $key => [$name,$time,$tag,$question,$answer,$follow,$reply,$unread])
                    <button type="button" class="wj-thread" data-tag="{{ $tag }}" data-thread="{{ $key }}" aria-pressed="{{ $loop->first ? 'true' : 'false' }}">
                        <img loading="lazy" src="{{ asset('imgs/jet/avatar-'.$key.'.jpg') }}" alt="" width="44" height="44">
                        <span><b>{{ $name }}</b><small>{{ __tr($follow) }}</small></span><time>{{ $time }}</time>
                        @if($unread)<i>1</i>@endif
                    </button>
                @endforeach
                <div class="wj-no-match" hidden>{{ __tr('No conversations found') }}</div>
            </div>
            <div class="wj-conversations" aria-live="polite">
                @foreach($threads as $key => [$name,$time,$tag,$question,$answer,$follow,$reply])
                    <article class="wj-thread-view" data-chat="{{ $key }}" @if(!$loop->first) hidden @endif>
                        <header><button type="button" class="wj-back" aria-label="{{ __tr('Conversations') }}"><svg class="ji"><use href="#j-arrow-left"/></svg></button>
                        <img loading="lazy" src="{{ asset('imgs/jet/avatar-'.$key.'.jpg') }}" alt="" width="42" height="42">
                        <span><b>{{ $name }}</b><small>{{ __tr('Online') }}</small></span>
                        <em>{{ __tr($tag) }}</em><i class="fab fa-whatsapp" aria-label="WhatsApp"></i></header>
                        <div class="wj-feed">
                            <small>{{ __tr('Today') }}</small>
                            <div>{{ __tr($question) }}<time>{{ $time }}</time></div>
                            <div class="out">{{ __tr($answer) }}<svg class="ji"><use href="#j-check-check"/></svg></div>
                            <div>{{ __tr($follow) }}</div>
                            <div class="out">{{ __tr($reply) }}<svg class="ji"><use href="#j-check-check"/></svg></div>
                        </div>
                        <form class="wj-reply"><input maxlength="350" placeholder="{{ __tr('Try a reply in this preview…') }}" aria-label="{{ __tr('Preview a reply') }}" required><button type="submit" aria-label="{{ __tr('Add sample reply') }}"><svg class="ji"><use href="#j-send-horizontal"/></svg></button></form>
                    </article>
                @endforeach
            </div>
        </div>
    </div>
</section>
