{{-- Use the same authorized primary destinations at every viewport width. --}}
@php
    $primaryLinks = [];
    if (hasCentralAccess()) {
        $primaryLinks = [
            ['central.console', 'layout-dashboard', __tr('Home'), []],
            ['central.vendors', 'store', __tr('Vendors'), []],
            ['media.files.read_view', 'folder-closed', __tr('Media'), []],
            ['manage.configuration.read', 'settings', __tr('Settings'), ['pageType' => 'general']],
        ];
    } elseif (hasVendorAccess() || hasVendorUserAccess()) {
        $primaryLinks[] = ['vendor.console', 'layout-dashboard', __tr('Home'), []];
        if (hasVendorAccess('messaging')) {
            $primaryLinks[] = ['vendor.chat_message.contact.view', 'messages-square', __tr('Inbox'), []];
        }
        if (hasVendorAccess('manage_contacts')) {
            $primaryLinks[] = ['vendor.contact.read.list_view', 'contact-round', __tr('Contacts'), []];
        }
        if (hasVendorAccess('manage_campaigns')) {
            $primaryLinks[] = ['vendor.campaign.read.list_view', 'megaphone', __tr('Campaigns'), []];
        }
    }
    $currentSection = request()->route()?->getName();
    if (in_array($currentSection, ['vendor.contact.group.read.list_view', 'vendor.contact.custom_field.read.list_view'], true)) {
        $currentSection = 'vendor.contact.read.list_view';
    }
@endphp
    <nav id="wjPhoneDock" aria-label="{{ __tr('Main navigation') }}">
        @foreach ($primaryLinks as [$routeName, $icon, $label, $parameters])
            <a href="{{ route($routeName, $parameters) }}" @if($currentSection === $routeName) aria-current="page" @endif>
                <span><svg class="ji" aria-hidden="true"><use href="#j-{{ $icon }}"/></svg></span>
                <b>{{ $label }}</b>
            </a>
        @endforeach
        <button type="button" id="wjPhoneMore"
            aria-controls="sidenav-main" aria-expanded="false"
            @if(!in_array($currentSection, array_column($primaryLinks, 0), true)) class="wj-secondary-page" @endif>
            <span><svg class="ji" aria-hidden="true"><use href="#j-ellipsis"/></svg></span>
            <b>{{ __tr('More') }}</b>
        </button>
    </nav>
