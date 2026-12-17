@php
    $groups = [];
    foreach (\App\Support\JetWebsite::fields() as $key => $field) {
        $groups[$field['group']][$key] = $field;
    }
    $policies = \App\Support\JetWebsite::policies();
    $policyNames = array_column($policies, 'title');
@endphp
<style>
    .jet-admin { max-width: 970px; margin-inline: auto; }
    .jet-admin .jet-links { display: flex; flex-wrap: wrap; gap: 9px; margin-block: 16px 28px; }
    .jet-admin .jet-links a { margin: 0 !important; }
    .jet-admin p { color: var(--muted); font-size: 15px; line-height: 1.55; }
    .jet-admin details { border: 1px solid var(--line); background: var(--surface); border-radius: 16px; margin-block: 10px; }
    .jet-admin summary { font-size: 16px; font-weight: 620; padding: 16px 20px; cursor: pointer; color: var(--ink); }
    .jet-admin summary::marker { color: var(--leaf); }
    .jet-admin details[open] summary { border-bottom: 1px solid var(--line); }
    .jet-admin form { padding: 18px; }
    .jet-admin label { display: block; font-weight: 560; margin-bottom: 6px; }
    .jet-admin textarea.form-control { resize: vertical; height: auto !important; min-height: 92px; line-height: 1.55; }
    .jet-admin textarea.jet-body { min-height: 24rem; }
    .jet-admin .jet-save { display: flex; align-items: center; gap: 12px; flex-wrap: wrap; }
    .jet-admin h2 { margin-top: 32px; }
</style>
<section class="jet-admin">
    <h1>{{ __tr('Website & policies') }}</h1>
    <p>{{ __tr('Open one section, edit it and save before moving on. Saving publishes that section immediately and reloads the page. Clear a field to restore its default. Contact details are public, so use business details only.') }}</p>
    <div class="jet-links">
        <a class="btn btn-primary" href="{{ url('/') }}" target="_blank" rel="noopener">{{ __tr('View homepage') }} ↗</a>
        <a class="btn btn-light" href="{{ route('jet.legal') }}" target="_blank" rel="noopener">{{ __tr('View policies') }} ↗</a>
        <a class="btn btn-light" href="{{ route('manage.configuration.subscription-plans') }}">{{ __tr('Plan prices and limits') }}</a>
        <a class="btn btn-light" href="{{ route('manage.configuration.read', ['pageType'=>'general']) }}">{{ __tr('Contact form email') }}</a>
        <a class="btn btn-light" href="{{ route('central.branding') }}">{{ __tr('Name and logo') }}</a>
        <a class="btn btn-light" href="#jetDocuments">{{ __tr('Edit policies') }} ↓</a>
    </div>
    @foreach ($groups as $group => $items)
        @php
            $docIndex = array_search($group, $policyNames, true);
            $slug = $docIndex === false ? null : array_keys($policies)[$docIndex];
        @endphp
        @if ($docIndex === 0)
            <h2 id="jetDocuments">{{ __tr('Policies') }}</h2>
            <p>{{ __tr('Review these starting texts with a qualified local advisor. Confirm your identity, refund rules, retention, vendors, complaint contacts and applicable deadlines before accepting payments. Update the policy date under Business and contact details. Keep any separate registration terms in User & Vendor consistent.') }}</p>
            <p>{{ __tr('Use plain text. Start a heading with ## and a space, and put a blank line between paragraphs. HTML is displayed as text. Page links stay the same when you change titles.') }}</p>
        @elseif ($loop->iteration === 2)
            <h2>{{ __tr('Homepage') }}</h2>
        @endif
        <details>
            <summary>{{ __tr($group) }}</summary>
            <form class="lw-ajax-form lw-form" data-show-processing="true" method="post" action="{{ route('manage.configuration.write', ['pageType'=>'website']) }}">
                @csrf
                @foreach ($items as $key => $field)
                    @php
                        $value = $configurationData[$key] ?? '';
                        $value = trim((string) $value) === '' ? $field['sample'] : $value;
                    @endphp
                    <div class="form-group">
                        <label for="{{ $key }}">{{ __tr($field['label']) }}</label>
                        @if ($field['limit'] > 170)
                            <textarea class="form-control {{ $field['limit'] > 1000 ? 'jet-body' : '' }}" id="{{ $key }}" name="{{ $key }}" maxlength="{{ $field['limit'] }}" rows="{{ $field['limit'] > 1000 ? 18 : 3 }}" placeholder="{{ $field['hint'] }}">{{ old($key, $value) }}</textarea>
                        @else
                            <input class="form-control" type="{{ $field['control'] }}" id="{{ $key }}" name="{{ $key }}" maxlength="{{ $field['limit'] }}" value="{{ old($key, $value) }}" placeholder="{{ $field['hint'] }}">
                        @endif
                    </div>
                @endforeach
                <div class="jet-save">
                    <button type="submit" class="btn btn-primary">{{ __tr('Save and publish') }}</button>
                    <button type="reset" class="btn btn-light">{{ __tr('Undo unsaved edits') }}</button>
                    @if ($slug)
                        <a href="{{ route('jet.legal', ['policy'=>$slug]) }}" target="_blank" rel="noopener">{{ __tr('View published page') }} ↗</a>
                    @endif
                </div>
            </form>
        </details>
    @endforeach
</section>
