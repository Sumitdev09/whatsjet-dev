{{-- The regular QR dialog still handles connected phone numbers. --}}
<div id="wjQrSetup" class="modal" tabindex="-1" role="dialog" aria-modal="true" aria-labelledby="wjQrTitle" aria-describedby="wjQrHelp">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <button class="wj-qr-close" type="button" data-dismiss="modal" aria-label="{{ __tr('Close') }}">
                <svg class="ji" aria-hidden="true"><use href="#j-x"/></svg>
            </button>
            <span class="wj-qr-mark"><svg class="ji" aria-hidden="true"><use href="#j-qr-code"/></svg></span>
            <h2 id="wjQrTitle">{{ __tr('Connect your WhatsApp number') }}</h2>
            @if (hasVendorAccess('administrative'))
                <p id="wjQrHelp">{{ __tr('Connect a business number to get a QR code customers can scan to start a chat.') }}</p>
                <a class="wj-pill wj-lime" href="{{ route('vendor.settings.read', ['pageType' => 'whatsapp-cloud-api-setup']) }}">
                    {{ __tr('Set up WhatsApp') }}
                    <svg class="ji" aria-hidden="true"><use href="#j-arrow-right"/></svg>
                </a>
            @else
                <p id="wjQrHelp">{{ __tr('Ask your workspace admin to connect a WhatsApp business number to enable the chat QR code.') }}</p>
                <button type="button" class="wj-pill wj-ink" data-dismiss="modal">{{ __tr('Close') }}</button>
            @endif
        </div>
    </div>
</div>
