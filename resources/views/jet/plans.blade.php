@php
    $free = getFreePlan();
    $freeStructure = getConfigFreePlan();
    $saved = getPaidPlans();
    $offers = [];
    $hasBothPeriods = false;
    foreach (getConfigPaidPlans() as $key => $structure) {
        $item = $saved[$key] ?? [];
        if (empty($item['enabled'])) {
            continue;
        }
        $periods = array_filter($item['charges'] ?? [], static fn ($rate) =>
            !empty($rate['enabled']) && is_numeric($rate['charge'] ?? null)
        );
        if (!$periods) {
            continue;
        }
        $hasBothPeriods = $hasBothPeriods || isset($periods['monthly'], $periods['yearly']);
        $offers[$key] = [$item, $structure, $periods];
    }
    $audiences = [
        'plan_4' => $site['home_offer_0'],
        'plan_5' => $site['home_offer_1'],
        'plan_6' => $site['home_offer_2'],
    ];
    $canManage = isLoggedIn() && hasCentralAccess();
    $canSubscribe = isLoggedIn() && !$canManage && hasVendorAccess('administrative');
@endphp
<section id="pricing" aria-labelledby="wjPlansTitle">
    <div class="wj-max wj-section">
        <div class="wj-kicker">{{ __tr('Pricing') }}</div>
        <h2 id="wjPlansTitle">{{ $site['home_pricing'] }}</h2>
        @if($hasBothPeriods)
            <fieldset class="wj-periods">
                <legend class="wj-visually-hidden">{{ __tr('Billing period') }}</legend>
                <label><input type="radio" name="wj-period" value="monthly" checked><span>{{ __tr('Monthly') }}</span></label>
                <label><input type="radio" name="wj-period" value="yearly"><span>{{ __tr('Yearly') }}</span></label>
            </fieldset>
        @endif
        @if($offers)
            <div class="wj-offers">
                @foreach ($offers as $key => [$item, $structure, $periods])
                    @php
                        $hasChoice = isset($periods['monthly'], $periods['yearly']);
                        $yearSaving = $hasChoice ? 12 * $periods['monthly']['charge'] - $periods['yearly']['charge'] : 0;
                        $title = $item['title'] ?? $structure['title'];
                    @endphp
                    <article class="wj-offer{{ !empty($item['popular']) ? ' wj-suggested' : '' }}">
                        <div class="wj-offer-top">
                            <h3>{{ $title }}</h3>
                            @if(!empty($item['popular']))
                                <span>{{ __tr('Recommended') }}</span>
                            @endif
                        </div>
                        @if(isset($audiences[$key]))<p>{{ $audiences[$key] }}</p>@endif
                        <div class="wj-rates">
                            @foreach ($periods as $period => $rate)
                                <div @if($hasChoice) data-cycle="{{ $period }}" @endif>
                                    <strong>{{ formatAmount($rate['charge'], true, true) }}</strong>
                                    <span>/ {{ $period === 'monthly' ? __tr('month') : __tr('year') }}</span>
                                    @if($yearSaving > 0 && $period === 'yearly')
                                        <small>{{ __tr('Annual savings') }} · {{ formatAmount($yearSaving, true, true) }}</small>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                        <ul>
                            @foreach ($structure['features'] as $featureKey => $definition)
                                @php
                                    $limit = (int) ($item['features'][$featureKey]['limit'] ?? 0);
                                    $switch = ($definition['type'] ?? '') === 'switch';
                                @endphp
                                <li>
                                    <svg class="ji" aria-hidden="true"><use href="#j-{{ $limit ? 'check' : 'x' }}"/></svg>
                                    <span>
                                        @if(!$switch)
                                            <b>{{ $limit < 0 ? __tr('Unlimited') : number_format($limit) }}</b>
                                        @endif
                                        {{ $definition['description'] }} {{ $definition['limit_duration_title'] ?? '' }}
                                        @if($switch && !$limit)<small>{{ __tr('Not included') }}</small>@endif
                                    </span>
                                </li>
                            @endforeach
                        </ul>
                        <div class="wj-offer-cta">
                            @if($canManage)
                                <a class="wj-pill" href="{{ route('manage.configuration.subscription-plans') }}">{{ __tr('Manage plans') }} <svg class="ji" aria-hidden="true"><use href="#j-arrow-right"/></svg></a>
                            @else
                                @foreach ($periods as $period => $rate)
                                    <a class="wj-pill" @if($hasChoice) data-cycle="{{ $period }}" @endif
                                       href="{{ $canSubscribe ? route('subscription.read.show') . '#' . $key . $period : route('user.contact.form', ['plan' => $key, 'cycle' => $period]) }}">
                                        {{ $canSubscribe ? __tr('View subscription') : __tr('Ask about') . ' ' . $title }}
                                        <svg class="ji" aria-hidden="true"><use href="#j-arrow-right"/></svg>
                                    </a>
                                @endforeach
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
        @if(!empty($free['enabled']))
            <div class="wj-free-offer">
                <div>
                    <h3>{{ $free['title'] ?? __tr('Free') }} · {{ formatAmount(0, true, true) }}</h3>
                    <p>
                        @foreach(['contacts','campaigns','bot_flows'] as $featureKey)
                            @php $amount = (int) ($free['features'][$featureKey]['limit'] ?? 0); @endphp
                            {{ $amount < 0 ? __tr('Unlimited') : number_format($amount) }}
                            {{ $freeStructure['features'][$featureKey]['description'] }}
                            {{ $freeStructure['features'][$featureKey]['limit_duration_title'] ?? '' }}{{ $loop->last ? '' : ' · ' }}
                        @endforeach
                    </p>
                    <details>
                        <summary>{{ __tr('All free plan limits') }}</summary>
                        @foreach($freeStructure['features'] as $featureKey => $definition)
                            @php $limit = (int) ($free['features'][$featureKey]['limit'] ?? 0); @endphp
                            <div>{{ $definition['description'] }} {{ $definition['limit_duration_title'] ?? '' }} ·
                                @if(($definition['type'] ?? '') === 'switch')
                                    {{ $limit ? __tr('Included') : __tr('Not included') }}
                                @else
                                    {{ $limit < 0 ? __tr('Unlimited') : number_format($limit) }}
                                @endif
                            </div>
                        @endforeach
                    </details>
                </div>
                <a class="wj-pill wj-ink" href="{{ $joinUrl }}">{{ $joinLabel }} <svg class="ji" aria-hidden="true"><use href="#j-arrow-right"/></svg></a>
            </div>
        @elseif(!$offers)
            <p class="wj-pricing-note"><a href="{{ route('user.contact.form') }}">{{ __tr('Contact us for current plans') }}</a></p>
        @endif
        <p class="wj-pricing-note">
            {{ __tr('WhatsApp messaging fees are separate.') }}
            <a href="https://business.whatsapp.com/products/platform-pricing" target="_blank" rel="noopener noreferrer">{{ __tr('See Meta rates') }} <svg class="ji" aria-hidden="true"><use href="#j-arrow-up-right"/></svg></a>
        </p>
        <div class="jet-plan-links">
            <a href="{{ route('jet.legal', ['policy'=>'payments']) }}">{{ __tr('Payments and billing') }}</a>
            <a href="{{ route('jet.legal', ['policy'=>'refunds']) }}">{{ __tr('Refunds and cancellations') }}</a>
        </div>
    </div>
</section>
