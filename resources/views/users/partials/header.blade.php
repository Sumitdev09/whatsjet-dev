@php
    $wjIcon = [
        'central.vendors' => 'store',
        'central.subscriptions' => 'credit-card',
        'central.subscription.manual_subscription.read.list_view' => 'credit-card',
        'media.files.read_view' => 'folder-closed',
        'manage.translations.languages' => 'languages',
        'page.list' => 'files',
        'manage.configuration.read' => 'settings',
        'manage.configuration.subscription-plans' => 'layers',
        'central.addons.read.list' => 'panels-top-left',
        'vendor.campaign.read.list_view' => 'megaphone',
        'vendor.contact.read.list_view' => 'contact-round',
        'vendor.contact.group.read.list_view' => 'users-round',
        'vendor.contact.custom_field.read.list_view' => 'list-filter',
        'vendor.whatsapp_service.templates.read.list_view' => 'layers',
        'vendor.bot_reply.read.list_view' => 'bot',
        'vendor.bot_reply.bot_flow.read.list_view' => 'workflow',
        'vendor.bot_reply.bot_flow.builder.read.view' => 'workflow',
        'vendor.user.read.list_view' => 'users',
        'subscription.read.show' => 'credit-card',
        'vendor.whatsapp.message.log.view' => 'history',
        'vendor.settings.read' => 'settings',
        'user.profile.edit' => 'circle-user-round',
        'vendor.chat_message.contact.view' => 'messages-square',
    ][request()->route()?->getName()] ?? null;
@endphp
<div class="header pb-0 pt-5 pt-lg-6 d-flex align-items-center">
    <div class="container-fluid d-flex align-items-center">
        <div class="col-12 pl-0">
            <div class="mb-4">
                @isset($title)
                <h1 class="lw-page-title display-2 mt-md-4">@if($wjIcon)<span class="wj-heading-icon" aria-hidden="true"><svg class="ji"><use href="#j-{{ $wjIcon }}"/></svg></span>@endif{!! $title !!}</h1>
                @endisset
                @if (isset($description) && $description)
                <p class="mt-0 mb-3">{{ $description }}</p>
                @endif
            </div>
        </div>
    </div>
</div>
