@extends('layouts.app', ['title' => __tr('CRM sync')])
@push('head')
<style>
#crmConnect{max-width:1160px;margin-inline:auto;padding-bottom:44px;container-type:inline-size}
#crmConnect *{box-sizing:border-box}
#crmConnect .cr-layout{display:grid;grid-template-columns:minmax(0,1.5fr) minmax(0,1fr);gap:20px;align-items:start}
#crmConnect .cr-panel{min-width:0;padding:clamp(17px,3.1cqw,32px);background:var(--surface);border:1px solid var(--line);border-radius:22px}
#crmConnect .cr-row{display:flex;flex-wrap:wrap;align-items:center;gap:9px}
#crmConnect .cr-between{justify-content:space-between}
#crmConnect .cr-gap{margin:0 0 18px}
#crmConnect .cr-chip{color:var(--ink);background:var(--soft);border-radius:30px;display:inline-flex;gap:7px;align-items:center;padding:7px 12px;font-size:12px;font-weight:650}
#crmConnect .cr-chip::before{content:"";border-radius:50%;height:8px;width:8px;background:var(--muted)}
#crmConnect .cr-chip[data-on="1"]::before{background:#15b668;box-shadow:0 0 0 3px #16b66421}
#crmConnect h2{font-size:21px;letter-spacing:-.55px;margin:0}
#crmConnect h3,#crmConnect label{display:block;color:var(--ink);font-size:15px;font-weight:650;margin:0 0 8px}
#crmConnect p,#crmConnect small{display:block;font-size:14px;line-height:1.55;color:var(--muted);margin:8px 0 15px}
#crmConnect .cr-rule{border-top:1px solid var(--line);padding-top:20px;margin-top:22px}
#crmConnect .cr-field{min-width:0;flex:1 1 200px;border-radius:12px;background:var(--soft);padding:12px 14px;width:100%;border:1px solid var(--line);font:13px/1.6 ui-monospace,monospace;color:var(--ink)}
#crmConnect textarea{resize:vertical;height:158px}
#crmConnect summary{cursor:pointer;margin:15px 0;color:var(--ink);font-size:14px;font-weight:600}
#crmConnect .btn{margin:0;min-height:42px;max-width:100%;white-space:normal}
#crmConnect .cr-counts{display:grid;grid-template-columns:1fr 1fr;gap:9px;margin-top:17px}
#crmConnect .cr-counts div{border-radius:14px;padding:14px;background:var(--soft);font-size:13px;color:var(--muted)}
#crmConnect strong{color:var(--ink);font-weight:650}
#crmConnect .cr-counts strong{font-size:25px;display:block;overflow-wrap:anywhere}
#crmConnect .cr-label{font-size:12px;color:var(--ink);font-weight:600;padding:6px 10px;border-radius:8px;background:var(--soft)}
#crmConnect .cr-label:first-child{background:#dffbc9;color:#183c21}
#crmConnect [hidden]{display:none!important}
#crmConnect #crNote:not(:empty){border-radius:12px;padding:12px;background:var(--soft);margin-top:15px;color:var(--ink);font-size:14px}
#crmConnect .cr-mark{background:var(--lime);color:#102439;border-radius:14px;width:42px;height:42px;display:grid;place-items:center}
@container (max-width:760px){#crmConnect .cr-layout{grid-template-columns:1fr;gap:14px}}
@container (max-width:380px){#crmConnect .cr-copy .btn{width:100%}#crmConnect .cr-field{flex-basis:100%}}
</style>
@endpush
@section('content')
@include('users.partials.header', ['title' => __tr('CRM sync'), 'class' => 'col-lg-7'])
@php($enabled = !empty($bridge->token_hash))
<div class="container-fluid mt-lg--6">
<div id="crmConnect" data-key-url="{{ route('vendor.crm.key', [], false) }}">
    <div class="cr-row cr-between cr-gap">
        <a href="{{ route('vendor.contact.read.list_view') }}" class="btn btn-secondary"><i class="fas fa-arrow-left" aria-hidden="true"></i> Contacts</a>
        <span class="cr-chip" id="crState" data-on="{{ (int) $enabled }}">{{ $enabled ? 'Key active' : 'Sync off' }}</span>
    </div>
    <div class="cr-layout">
        <section class="cr-panel">
            <div class="cr-row"><span class="cr-mark"><i class="fas fa-link" aria-hidden="true"></i></span><h2>Connect your CRM</h2></div>
            <p>Bring Meta, website and CRM leads into your contacts automatically.</p>
            <div class="cr-rule">
                <label for="crUrl">1. Webhook URL</label>
                <div class="cr-row cr-copy">
                    <input id="crUrl" class="cr-field" type="text" readonly value="{{ $endpoint }}">
                    <button type="button" class="btn btn-secondary" data-copy="crUrl">Copy URL</button>
                </div>
            </div>
            <div class="cr-rule">
                <h3>2. Connection key</h3>
                @unless($allowed)
                    <p><strong>Sync paused.</strong> Your plan needs API and Webhook Access to accept leads.</p>
                @endunless
                <p id="crHelp" @unless($allowed) hidden @endunless>{{ $enabled ? 'Only the CRM should have this key. Rotate it if you need a replacement.' : 'Generate a key and save it in your CRM’s secure integration settings.' }}</p>
                <div id="crSecretBox" hidden>
                    <div class="cr-row cr-copy">
                        <input aria-label="New connection key" autocomplete="off" class="cr-field" type="password" id="crSecret" readonly>
                        <button type="button" class="btn btn-primary" data-copy="crSecret">Copy key</button>
                    </div>
                    <small>Available only on this screen. Keep it out of chats, prompts and screenshots.</small>
                </div>
                <div class="cr-row">
                    <button type="button" class="btn btn-primary" id="crGenerate" @unless($allowed) hidden @endunless>{{ $enabled ? 'Rotate key' : 'Generate key' }}</button>
                    <button type="button" class="btn btn-danger" id="crRevoke" @if(!$enabled) hidden @endif>Revoke key</button>
                </div>
            </div>
            <div class="cr-rule">
                <h3>3. Set up delivery</h3>
                <p>Give this prompt to your CRM developer or coding tool. It includes your webhook URL. Save the key separately, then run the connection test in your CRM.</p>
                <button type="button" class="btn btn-dark" data-copy="crPrompt"><i class="far fa-copy" aria-hidden="true"></i> Copy CRM prompt</button>
                <details><summary>Read the integration prompt</summary><textarea class="cr-field" aria-label="CRM integration prompt" id="crPrompt" readonly>{{ $prompt }}</textarea></details>
            </div>
            <div id="crNote" role="status" aria-live="polite"></div>
        </section>
        <aside class="cr-panel">
            <h2>Lead activity</h2>
            <div class="cr-counts">
                <div><strong>{{ number_format($bridge->created_count ?? 0) }}</strong>New contacts</div>
                <div><strong>{{ number_format($bridge->matched_count ?? 0) }}</strong>Matched leads</div>
            </div>
            @if(!empty($bridge->last_sync_at))
                <p>Last received from <strong>{{ $sources[$bridge->last_source] }}</strong><br>{{ \Carbon\Carbon::parse($bridge->last_sync_at)->utc()->format('M j, Y · H:i') }} UTC</p>
            @else
                <p>No leads received yet. A connection test doesn’t create a contact.</p>
            @endif
            @if($limit >= 0)
                <p><strong>{{ number_format($usage) }} of {{ number_format($limit) }}</strong> contacts used across this workspace.
                    @if($usage >= $limit)
                        New numbers are paused until there is space. Existing contacts can still receive labels.
                    @endif
                </p>
            @endif
            <a href="{{ route('vendor.crm.show') }}" class="btn btn-secondary" id="crRefresh">Refresh activity</a>
            <div class="cr-rule">
                <h3>Destination</h3>
                <p>The first lead creates the <strong>CRM Leads</strong> group. Each phone number gets one contact in this workspace.</p>
                <div class="cr-row">
                    <span class="cr-label">New Contact</span>
                    @foreach($sources as $source)
                        <span class="cr-label">{{ $source }}</span>
                    @endforeach
                </div>
                <p>Each lead adds its source label. Only new entries get the New Contact label. Existing names and opt-outs stay unchanged.</p>
                <p><i class="fas fa-shield-alt" aria-hidden="true"></i> New contacts start opted out of marketing. Sync sends no messages.</p>
            </div>
        </aside>
    </div>
</div>
</div>
@endsection
@push('appScripts')
<script>
(() => {
    const byId = id => document.getElementById(id);
    const root = byId('crmConnect'), state = byId('crState'), secret = byId('crSecret');
    const generate = byId('crGenerate'), revoke = byId('crRevoke');
    const notify = message => { byId('crNote').textContent = message; };
    const clear = () => { secret.value = ''; byId('crSecretBox').hidden = true; };
    window.addEventListener('pagehide', clear);
    byId('crRefresh').onclick = event => {
        if (secret.value && !confirm('Refresh and hide the new key? Save it in your CRM first.')) event.preventDefault();
    };
    root.querySelectorAll('[data-copy]').forEach(button => {
        button.onclick = async () => {
            const field = byId(button.dataset.copy);
            if (!field.value) return;
            try {
                await navigator.clipboard.writeText(field.value);
                button.disabled = true;
                const original = button.innerHTML;
                button.textContent = 'Copied';
                setTimeout(() => { button.innerHTML = original; button.disabled = false; }, 1600);
                notify(field === secret ? 'Key copied. Save it in the CRM’s secure settings now.' : 'Copied to clipboard.');
            } catch {
                if (field.closest('details')) field.closest('details').open = true;
                if (field === secret) {
                    field.type = 'text';
                    field.addEventListener('blur', () => { field.type = 'password'; }, {once: true});
                }
                field.focus();
                field.select();
                notify('Clipboard access is unavailable. Copy the selected text manually.');
            }
        };
    });
    async function changeKey(action) {
        if (action === 'rotate' && !confirm('Replace this key? The CRM must use the new key immediately.')) return;
        if (action === 'revoke' && !confirm('Stop incoming leads? Existing contacts will be kept.')) return;
        generate.disabled = revoke.disabled = true;
        try {
            const result = await fetch(root.dataset.keyUrl, {
                method:'POST', credentials:'same-origin', cache:'no-store', redirect:'error',
                headers:{'Content-Type':'application/json','Accept':'application/json',
                  'X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').content, 'X-Requested-With':'XMLHttpRequest'},
                body:JSON.stringify({action})
            });
            const data = await result.json();
            if (!result.ok || (action === 'revoke' ? data.token !== null : !/^wj_crm_[a-f0-9]{64}$/.test(data.token))) throw Error();
            clear();
            const on = Boolean(data.token);
            state.dataset.on = on ? '1' : '0';
            state.textContent = on ? 'Key active' : 'Sync off';
            generate.textContent = on ? 'Rotate key' : 'Generate key';
            revoke.hidden = !on;
            if (on) {
                secret.value = data.token;
                byId('crSecretBox').hidden = false;
            }
            byId('crHelp').textContent = on ? 'Copy your new key before leaving this page.' : 'The previous key no longer works. Your contacts are unchanged.';
            notify(on ? 'New key ready.' : 'Key revoked.');
        } catch {
            notify('Could not confirm the change. Refresh and check your key status before retrying.');
            byId('crHelp').textContent = byId('crNote').textContent;
        } finally { generate.disabled = revoke.disabled = false; }
    }
    generate.onclick = () => changeKey(state.dataset.on === '1' ? 'rotate' : 'create');
    revoke.onclick = () => changeKey('revoke');
})();
</script>
@endpush
