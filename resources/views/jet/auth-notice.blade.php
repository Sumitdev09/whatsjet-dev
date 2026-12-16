<div class="wj-auth-notice" id="wjAuthNotice">
    <span class="wj-notice-icon" aria-hidden="true">
        <svg class="ji"><use href="#{{ $signedIn ? 'j-check' : 'j-shield-check' }}"/></svg>
    </span>
    <div role="status" aria-live="polite" aria-atomic="true">
        <strong>{{ $signedIn ? __tr('Welcome back') : __tr('Signed out') }}</strong>
        <span>{{ $signedIn ? __tr('You’re signed in.') : __tr('You can safely close this tab.') }}</span>
    </div>
    <button type="button" aria-label="{{ __tr('Dismiss notification') }}">
        <svg class="ji" aria-hidden="true"><use href="#j-x"/></svg>
    </button>
</div>
