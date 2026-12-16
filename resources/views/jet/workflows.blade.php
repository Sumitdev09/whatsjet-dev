<section id="workflows" class="wj-section wj-max wj-tour" aria-labelledby="wjTourTitle">
    <div class="wj-kicker">{{ __tr('How it works') }}</div>
    <h2 id="wjTourTitle">{{ $site['home_workflows'] }}</h2>
    @php
        $examples = [
            'support' => [
                'label' => $site['home_flow_1_label'], 'icon' => 'headset',
                'title' => $site['home_flow_1_title'],
                'intro' => $site['home_flow_1_intro'],
                'steps' => [
                    ['inbox', $site['home_flow0_1_title'], $site['home_flow0_1_copy']],
                    ['user-round-check', $site['home_flow0_2_title'], $site['home_flow0_2_copy']],
                    ['check-check', $site['home_flow0_3_title'], $site['home_flow0_3_copy']],
                ],
            ],
            'campaigns' => [
                'label' => $site['home_flow_2_label'], 'icon' => 'megaphone',
                'title' => $site['home_flow_2_title'],
                'intro' => $site['home_flow_2_intro'],
                'steps' => [
                    ['users-round', $site['home_flow1_1_title'], $site['home_flow1_1_copy']],
                    ['calendar-days', $site['home_flow1_2_title'], $site['home_flow1_2_copy']],
                    ['chart-column', $site['home_flow1_3_title'], $site['home_flow1_3_copy']],
                ],
            ],
            'flows' => [
                'label' => $site['home_flow_3_label'], 'icon' => 'workflow',
                'title' => $site['home_flow_3_title'],
                'intro' => $site['home_flow_3_intro'],
                'steps' => [
                    ['message-circle', $site['home_flow2_1_title'], $site['home_flow2_1_copy']],
                    ['bot', $site['home_flow2_2_title'], $site['home_flow2_2_copy']],
                    ['messages-square', $site['home_flow2_3_title'], $site['home_flow2_3_copy']],
                ],
            ],
        ];
    @endphp
    <div class="wj-case-select" role="group" aria-label="{{ __tr('Choose a workflow') }}" hidden>
        @foreach ($examples as $key => $example)
            <button type="button" aria-pressed="{{ $loop->first ? 'true' : 'false' }}" aria-controls="wj-case-{{ $key }}">
                <svg class="ji" aria-hidden="true"><use href="#j-{{ $example['icon'] }}"/></svg>
                {{ $example['label'] }}
            </button>
        @endforeach
    </div>
    @foreach ($examples as $key => $example)
        <article class="wj-case" id="wj-case-{{ $key }}">
            <div class="wj-case-copy">
                <span class="wj-case-type"><svg class="ji" aria-hidden="true"><use href="#j-{{ $example['icon'] }}"/></svg>{{ $example['label'] }}</span>
                <h3>{{ $example['title'] }}</h3>
                <p>{{ $example['intro'] }}</p>
                <a href="#pricing">{{ __tr('Compare plans') }} <svg class="ji" aria-hidden="true"><use href="#j-arrow-down"/></svg></a>
            </div>
            <div class="wj-case-diagram">
                <div class="wj-case-cap"><span></span>{{ __tr('Example workflow') }}</div>
                <ol>
                    @foreach ($example['steps'] as [$icon, $label, $copy])
                        <li>
                            <span><svg class="ji" aria-hidden="true"><use href="#j-{{ $icon }}"/></svg></span>
                            <div><strong>{{ $label }}</strong><p>{{ $copy }}</p></div>
                        </li>
                    @endforeach
                </ol>
            </div>
        </article>
    @endforeach
</section>

<section id="setup" class="wj-section wj-max wj-setup" aria-labelledby="wjSetupTitle">
    <div class="wj-kicker">{{ __tr('Getting started') }}</div>
    <h2 id="wjSetupTitle">{{ $site['home_setup'] }}</h2>
    <ol>
        @foreach ([
            [$site['home_setup_1_title'], $site['home_setup_1_copy']],
            [$site['home_setup_2_title'], $site['home_setup_2_copy']],
            [$site['home_setup_3_title'], $site['home_setup_3_copy']],
        ] as [$title, $description])
            <li>
                <span aria-hidden="true">0{{ $loop->iteration }}</span>
                <h3>{{ $title }}</h3>
                <p>{{ $description }}</p>
            </li>
        @endforeach
    </ol>
    <a class="wj-pill wj-ink" href="{{ $joinUrl }}">{{ $joinLabel }} <svg class="ji" aria-hidden="true"><use href="#j-arrow-right"/></svg></a>
</section>
