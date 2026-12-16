<header class="jet-hero" aria-labelledby="heroHeading">
    <div class="jet-hero-copy">
        <div class="jet-badge"><i class="fab fa-whatsapp" aria-hidden="true"></i>{{ $site['home_badge'] }}</div>
        <h1 id="heroHeading">{{ $site['home_line'] }} <span>{{ $site['home_accent'] }}</span></h1>
        <p>{{ $site['home_pitch'] }}</p>
        <a class="wj-pill jet-launch" href="{{ $joinUrl }}">
            {{ isLoggedIn() || !getAppSettings('enable_vendor_registration') ? $joinLabel : $site['home_launch'] }}
            <span><svg class="ji" aria-hidden="true"><use href="#j-arrow-right"/></svg></span>
        </a>
    </div>
    <div class="jet-sky" aria-hidden="true">
        <div class="jet-beams"></div>
        <div class="jet-scene" dir="ltr">
            <div class="jet-device">
                <div class="jet-glass">
                    <div class="jet-status">9:41<span></span><svg viewBox="0 0 60 14" fill="currentColor"><path d="M1 9h3v4H1zm5-3h3v7H6zm5-3h3v10h-3zm5-2h3v12h-3zM22 4q8-7 16 0l-2 2q-6-5-12 0zm3 3q5-4.5 10 0l-2 2q-3-2.5-6 0zm3 3q2-1.6 4 0l-2 3z"/><rect x="41" y="2" width="16" height="10" rx="2.5" fill="none" stroke="currentColor"/><rect x="43" y="4" width="12" height="6" rx="1"/><path d="M58 5h1.5v4H58z"/></svg></div>
                    <div class="jet-chats">WhatsApp <svg class="ji"><use href="#j-square-pen"/></svg><svg class="ji"><use href="#j-ellipsis"/></svg></div>
                    <div class="jet-mock-search"><svg class="ji"><use href="#j-search"/></svg>{{ __tr('Search chats') }}</div>
                    @foreach([
                        ['Maya Patel', 'Is the olive bag still in stock?', '9:41', 2],
                        ['James Wilson', 'Thanks for the quick reply!', '9:38', 0],
                        ['Aisha Khan', 'My order just arrived!', '9:24', 1],
                        ['Leo Martin', 'See you on Saturday.', '9:12', 0],
                        ['Ellie Rose', 'Can I get a gift card?', '8:58', 0],
                    ] as [$person, $line, $time, $count])
                        <div class="jet-convo">
                            <img src="{{ asset('imgs/jet/avatar-'.$loop->index.'.jpg') }}" width="40" height="40" alt="">
                            <span><b>{{ $person }}</b><small>@if(!$count)<svg class="ji"><use href="#j-check-check"/></svg>@endif{{ __tr($line) }}</small></span>
                            <span>{{ $time }}@if($count)<b>{{ $count }}</b>@endif</span>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="jet-float jet-deal">
                <div class="jet-text">
                    <b>{{ __tr('Hi Maya!') }}</b>
                    <p>{{ __tr('Our weekend sale is live. Get 20% off your favorite bags through Sunday.') }}</p>
                    <div>{{ __tr('Use code') }} <strong>WEEKEND20</strong></div>
                    <small>9:38 AM</small>
                </div>
                <div class="jet-link"><svg class="ji"><use href="#j-arrow-up-right"/></svg>{{ __tr('Shop the sale') }}</div>
                <span class="jet-mark"><svg class="ji"><use href="#j-store"/></svg></span>
            </div>
            <div class="jet-float jet-trip">
                <div class="jet-text">
                    <b>{{ __tr('Hey James,') }}</b>
                    <p>{{ __tr('Your island escape is booked! Here’s a little preview.') }}</p>
                    <img src="{{ asset('imgs/jet/island.svg') }}" alt="" width="440" height="164">
                    <small>9:40 AM</small>
                </div>
                <div class="jet-link"><svg class="ji"><use href="#j-arrow-up-right"/></svg>{{ __tr('View booking') }}</div>
                <span class="jet-mark"><svg class="ji"><use href="#j-send"/></svg></span>
            </div>
            <span class="jet-pop jet-pop-a"><i></i></span><span class="jet-pop jet-pop-b"><i></i></span>
            <span class="jet-star jet-star-a"></span><span class="jet-star jet-star-b"></span><span class="jet-star jet-star-c"></span>
        </div>
    </div>
</header>
