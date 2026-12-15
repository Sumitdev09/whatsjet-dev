<span class="wj-brand">
    @if(getAppSettings('logo_image_url') == asset('imgs/logo.svg'))
        <img src="{{ asset('imgs/jet/mark.svg') }}" alt="" width="36" height="36">
        <span>{{ getAppSettings('name') }}</span>
    @else
        <img class="wj-custom-logo" src="{{ getAppSettings(getUserAppTheme() == 'dark' ? 'dark_theme_logo_image_url' : 'logo_image_url') }}" alt="{{ getAppSettings('name') }}">
    @endif
</span>
