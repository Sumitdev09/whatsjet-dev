<section id="examples" class="jet-examples wj-max wj-section" aria-labelledby="exampleTitle">
    <div class="jet-editor">
        <div class="wj-kicker">{{ __tr('Campaign examples') }}</div>
        <h2 id="exampleTitle">{{ $site['home_sample_h'] }}</h2>
        <p>{{ $site['home_sample_desc'] }}</p>
        @php
            $samples = [
                ['store', $site['home_sample_1_label'], $site['home_sample_1_sender'], $site['home_sample_1_body'], $site['home_sample_1_action']],
                ['send', $site['home_sample_2_label'], $site['home_sample_2_sender'], $site['home_sample_2_body'], $site['home_sample_2_action']],
                ['ticket-check', $site['home_sample_3_label'], $site['home_sample_3_sender'], $site['home_sample_3_body'], $site['home_sample_3_action']],
            ];
        @endphp
        <div class="jet-personalize" hidden>
            <div role="group" aria-label="{{ __tr('Choose a message') }}">
                @foreach($samples as [$icon,$label])
                    <button type="button" aria-controls="jetSample{{ $loop->index }}" aria-pressed="{{ $loop->first ? 'true' : 'false' }}"><svg class="ji" aria-hidden="true"><use href="#j-{{ $icon }}"/></svg>{{ $label }}</button>
                @endforeach
            </div>
            <label for="jetFirst">{{ __tr('Sample first name') }}</label>
            <div class="jet-name"><svg class="ji" aria-hidden="true"><use href="#j-user-round"/></svg><input type="text" maxlength="28" id="jetFirst" value="Maya" autocomplete="off" spellcheck="false"></div>
            <small>{{ __tr('Preview only. Use a fictional name.') }}</small>
        </div>
    </div>
    <div class="jet-samples" aria-live="polite">
        @foreach($samples as [$icon,$label,$sender,$example,$action])
            <article id="jetSample{{ $loop->index }}">
                <div><span><svg class="ji" aria-hidden="true"><use href="#j-{{ $icon }}"/></svg></span>{{ $sender }}<i class="fab fa-whatsapp" aria-hidden="true"></i></div>
                <div class="jet-note">
                    @if($icon === 'send')
                        <img loading="lazy" src="{{ asset('imgs/jet/island.svg') }}" alt="" width="440" height="164">
                    @endif
                    <p>{{ __tr('Hi') }} <bdi data-jet-name>Maya</bdi>!</p>
                    <p>{{ $example }}</p>
                    <small>9:41 AM</small>
                    <span><svg class="ji" aria-hidden="true"><use href="#j-arrow-up-right"/></svg>{{ $action }}</span>
                </div>
            </article>
        @endforeach
    </div>
</section>
