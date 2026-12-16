<section id="workflows" class="wj-section wj-max wj-tour" aria-labelledby="wjTourTitle">
    <div class="wj-kicker">{{ __tr('How it works') }}</div>
    <h2 id="wjTourTitle">{{ __tr('What happens after the first message?') }}</h2>
    @php
        $examples = [
            'support' => [
                'label' => 'Customer support', 'icon' => 'headset',
                'title' => 'Keep an order question with one owner',
                'intro' => 'A customer asks about a delivery. The teammate who takes over can read the earlier messages before replying.',
                'steps' => [
                    ['inbox', 'A customer writes in', 'Has my order shipped yet?'],
                    ['user-round-check', 'Assign the chat', 'The support lead assigns the conversation to Maya.'],
                    ['check-check', 'Reply from the shared number', 'It shipped this morning. Your tracking link is on the way.'],
                ],
            ],
            'campaigns' => [
                'label' => 'Campaigns', 'icon' => 'megaphone',
                'title' => 'Tell interested customers when stock returns',
                'intro' => 'Group customers who asked for updates. Send a relevant template and follow up with people who reply.',
                'steps' => [
                    ['users-round', 'Choose an audience', 'Select the back-in-stock group and check marketing consent.'],
                    ['calendar-days', 'Schedule an approved template', 'The blue backpack is available again. Would you like the link?'],
                    ['chart-column', 'Review delivery', 'Check the message log for failures and answer replies in the inbox.'],
                ],
            ],
            'flows' => [
                'label' => 'Automation', 'icon' => 'workflow',
                'title' => 'Answer routine questions as they arrive',
                'intro' => 'Use a trigger in Bot Flows to answer a common question. Keep the conversation available to your team for anything more specific.',
                'steps' => [
                    ['message-circle', 'Choose a trigger', 'A customer sends the word “hours”.'],
                    ['bot', 'Send a saved answer', 'We are open Monday to Saturday, 9 am to 6 pm.'],
                    ['messages-square', 'Continue in the inbox', 'A teammate can pick up a follow-up question about holiday hours.'],
                ],
            ],
        ];
    @endphp
    <div class="wj-case-select" role="group" aria-label="{{ __tr('Choose a workflow') }}" hidden>
        @foreach ($examples as $key => $example)
            <button type="button" aria-pressed="{{ $loop->first ? 'true' : 'false' }}" aria-controls="wj-case-{{ $key }}">
                <svg class="ji" aria-hidden="true"><use href="#j-{{ $example['icon'] }}"/></svg>
                {{ __tr($example['label']) }}
            </button>
        @endforeach
    </div>
    @foreach ($examples as $key => $example)
        <article class="wj-case" id="wj-case-{{ $key }}">
            <div class="wj-case-copy">
                <span class="wj-case-type"><svg class="ji" aria-hidden="true"><use href="#j-{{ $example['icon'] }}"/></svg>{{ __tr($example['label']) }}</span>
                <h3>{{ __tr($example['title']) }}</h3>
                <p>{{ __tr($example['intro']) }}</p>
                <a href="#pricing">{{ __tr('Compare plans') }} <svg class="ji" aria-hidden="true"><use href="#j-arrow-down"/></svg></a>
            </div>
            <div class="wj-case-diagram">
                <div class="wj-case-cap"><span></span>{{ __tr('Example workflow') }}</div>
                <ol>
                    @foreach ($example['steps'] as [$icon, $label, $copy])
                        <li>
                            <span><svg class="ji" aria-hidden="true"><use href="#j-{{ $icon }}"/></svg></span>
                            <div><strong>{{ __tr($label) }}</strong><p>{{ __tr($copy) }}</p></div>
                        </li>
                    @endforeach
                </ol>
            </div>
        </article>
    @endforeach
</section>

<section id="setup" class="wj-section wj-max wj-setup" aria-labelledby="wjSetupTitle">
    <div class="wj-kicker">{{ __tr('Getting started') }}</div>
    <h2 id="wjSetupTitle">{{ __tr('Connect your number and invite your team') }}</h2>
    <ol>
        @foreach ([
            ['Create a workspace', 'Register your business and choose a plan based on your contact list, team size and campaign volume.'],
            ['Connect WhatsApp', 'Have your Meta business account and eligible phone number ready. Open Settings, then WhatsApp Setup, and follow the connection steps.'],
            ['Test a conversation', 'Send a message to your business number from another phone and reply from Inbox. Invite teammates and choose what they can access.'],
        ] as [$title, $description])
            <li>
                <span aria-hidden="true">0{{ $loop->iteration }}</span>
                <h3>{{ __tr($title) }}</h3>
                <p>{{ __tr($description) }}</p>
            </li>
        @endforeach
    </ol>
    <a class="wj-pill wj-ink" href="{{ $joinUrl }}">{{ $joinLabel }} <svg class="ji" aria-hidden="true"><use href="#j-arrow-right"/></svg></a>
</section>
