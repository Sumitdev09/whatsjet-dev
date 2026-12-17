@php
    $withName = \App\Support\Branding::showName();
    $theme = getUserAppTheme();
    $brandName = getAppSettings('name');
@endphp
<span class="wj-brand" title="{{ $brandName }}">
    @foreach(['logo', 'small_logo'] as $slot)
        <picture class="{{ $slot === 'logo' ? 'wj-brand-main' : 'wj-brand-small' }}">
            @if($theme === 'system_default')
                <source media="(prefers-color-scheme: dark)" srcset="{{ getAppSettings('dark_theme_'.$slot.'_image_url') }}">
            @endif
            <img src="{{ getAppSettings(($theme === 'dark' ? 'dark_theme_' : '').$slot.'_image_url') }}"
                alt="{{ $withName && $slot === 'logo' ? '' : $brandName }}"
                @if($withName || $slot === 'small_logo') width="36" height="36" @else class="wj-custom-logo" @endif>
        </picture>
    @endforeach
    @if($withName)<span>{{ $brandName }}</span>@endif
</span>
