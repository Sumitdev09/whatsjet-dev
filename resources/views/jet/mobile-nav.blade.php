{{-- Mirror the sidebar permissions. The same menu is used for all secondary pages. --}}
@php
    $phoneLinks = [];
    if (hasCentralAccess()) {
        $phoneLinks = [
            ['central.console', 'layout-dashboard', __tr('Home'), []],
            ['central.vendors', 'store', __tr('Vendors'), []],
            ['media.files.read_view', 'folder-closed', __tr('Media'), []],
            ['manage.configuration.read', 'settings', __tr('Settings'), ['pageType' => 'general']],
        ];
    } elseif (hasVendorAccess() || hasVendorUserAccess()) {
        $phoneLinks[] = ['vendor.console', 'layout-dashboard', __tr('Home'), []];
        if (hasVendorAccess('messaging')) {
            $phoneLinks[] = ['vendor.chat_message.contact.view', 'messages-square', __tr('Inbox'), []];
        }
        if (hasVendorAccess('manage_contacts')) {
            $phoneLinks[] = ['vendor.contact.read.list_view', 'contact-round', __tr('Contacts'), []];
        }
        if (hasVendorAccess('manage_campaigns')) {
            $phoneLinks[] = ['vendor.campaign.read.list_view', 'megaphone', __tr('Campaigns'), []];
        }
    }
    $currentSection = request()->route()?->getName();
    if (in_array($currentSection, ['vendor.contact.group.read.list_view', 'vendor.contact.custom_field.read.list_view'], true)) {
        $currentSection = 'vendor.contact.read.list_view';
    }
@endphp
@if ($phoneLinks)
    <nav id="wjPhoneDock" aria-label="{{ __tr('Main navigation') }}">
        @foreach ($phoneLinks as [$routeName, $icon, $label, $parameters])
            <a href="{{ route($routeName, $parameters) }}" @if($currentSection === $routeName) aria-current="page" @endif>
                <span><svg class="ji" aria-hidden="true"><use href="#j-{{ $icon }}"/></svg></span>
                <b>{{ $label }}</b>
            </a>
        @endforeach
        <button type="button" id="wjPhoneMore" data-toggle="collapse" data-target="#sidenav-collapse-main"
            aria-controls="sidenav-collapse-main" aria-expanded="false"
            @if(!in_array($currentSection, array_column($phoneLinks, 0), true)) class="wj-secondary-page" @endif>
            <span><svg class="ji" aria-hidden="true"><use href="#j-ellipsis"/></svg></span>
            <b>{{ __tr('More') }}</b>
        </button>
    </nav>
@endif
