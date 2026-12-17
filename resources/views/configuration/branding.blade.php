@extends('layouts.app', ['title' => __tr('Branding')])
@section('content')
@include('users.partials.header', ['title' => __tr('Branding'), 'description' => ''])
@php
    $brandFiles = [
        'logo' => __tr('Main logo'),
        'small_logo' => __tr('Compact sidebar icon'),
        'favicon' => __tr('Browser tab icon'),
        'dark_theme_logo' => __tr('Dark mode logo'),
        'dark_theme_small_logo' => __tr('Dark sidebar icon'),
        'dark_theme_favicon' => __tr('Dark browser tab icon'),
    ];
    $mode = old('brand_display', \App\Support\Branding::showName() ? 'both' : 'logo');
@endphp
<style>
#wjBrand{max-width:940px;margin:auto;padding-bottom:48px;color:var(--ink)}
#wjBrand form{background:var(--surface);border:1px solid var(--line);border-radius:22px;padding:clamp(16px,3vw,34px)}
#wjBrand p{font-size:15px;line-height:1.5;color:var(--muted)}
#wjBrand .brand-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:16px;margin:0 0 22px}
#wjBrand label,#wjBrand summary{display:block;font-weight:600;font-size:15px;margin-bottom:7px}
#wjBrand .brand-preview{display:flex;align-items:center;justify-content:center;padding:22px 12px;gap:10px;background:#f4f6f8;border-radius:16px;min-height:104px;color:#122337}
#wjBrand .brand-preview:last-child{background:#122337;color:white}
#wjBrand .brand-preview strong{font-size:24px;letter-spacing:-.05em;overflow:hidden;white-space:nowrap;text-overflow:ellipsis}
#wjBrand .brand-preview img{height:42px;width:42px;object-fit:contain;flex:none}
#wjBrand .brand-preview img.wide{width:auto;max-width:100%}
#wjBrand .brand-upload{display:flex;align-items:center;gap:16px;padding:16px 0;border-top:1px solid var(--line)}
#wjBrand .brand-upload img{width:64px;height:64px;padding:9px;object-fit:contain;border-radius:15px;background:var(--soft);border:1px solid var(--line)}
#wjBrand .brand-upload>div{min-width:0;flex:1}
#wjBrand input[type=file]{width:100%;font-size:14px;color:var(--muted)}
#wjBrand input::file-selector-button{border-radius:20px;border:0;font:inherit;font-weight:600;color:var(--leaf);background:var(--tint);cursor:pointer;padding:10px 16px;margin-inline-end:10px}
#wjBrand label.brand-reset{margin:8px 0 0;font-weight:450;color:var(--muted);font-size:14px}
#wjBrand summary{display:list-item;padding:16px 0;cursor:pointer;border-top:1px solid var(--line)}
#wjBrand .brand-status{background:var(--tint);color:var(--leaf);padding:15px 18px;border-radius:16px;margin-bottom:18px}
#wjBrand .brand-actions{border-top:1px solid var(--line);display:flex;gap:16px;align-items:center;padding-top:18px;flex-wrap:wrap}
@media(max-width:650px){#wjBrand .brand-grid{grid-template-columns:1fr;gap:10px}#wjBrand .brand-preview{min-height:76px;padding:14px}#wjBrand .brand-upload img{width:48px;height:48px}}
</style>
<section class="container-fluid" id="wjBrand">
    @if(session('branding_saved'))
        <div class="brand-status" role="status">{{ __tr('Branding saved. Your changes are live across the site.') }}</div>
    @endif
    @if($errors->any())
        <div role="alert" class="alert alert-danger">
            @foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach
        </div>
    @endif
    <form method="post" enctype="multipart/form-data" action="{{ route('central.branding.save') }}" data-default="{{ asset('imgs/jet/mark.svg') }}">
        @csrf
        <h2>{{ __tr('Website identity') }}</h2>
        <p>{{ __tr('The public website, sign-in pages and workspace share this branding. Individual business profiles keep their own logos.') }}</p>
        <div class="brand-grid">
            <div>
                <label for="brandName">{{ __tr('Website name') }}</label>
                <input id="brandName" class="form-control" name="name" required maxlength="80" value="{{ old('name', getAppSettings('name')) }}">
            </div>
            <div>
                <label for="brandMode">{{ __tr('Header style') }}</label>
                <select id="brandMode" name="brand_display" class="form-control">
                    <option value="both" @selected($mode === 'both')>{{ __tr('Logo and website name') }}</option>
                    <option value="logo" @selected($mode === 'logo')>{{ __tr('Logo already includes the name') }}</option>
                </select>
            </div>
        </div>
        <div class="brand-grid">
            @foreach(['logo', 'dark_theme_logo'] as $slot)
                <div class="brand-preview" data-preview="{{ $slot }}">
                    <img alt="" src="{{ getAppSettings($slot.'_image_url') }}"><strong>{{ getAppSettings('name') }}</strong>
                </div>
            @endforeach
        </div>
        <p>{{ __tr('Upload a PNG, JPEG or WebP up to 2 MB and 3000 pixels per side. A single logo works everywhere. Square icons work best in small spaces.') }}</p>
        @foreach($brandFiles as $slot => $label)
            @if($slot === 'small_logo')
                <details @if($errors->any()) open @endif>
                    <summary>{{ __tr('Optional icons and dark mode images') }}</summary>
            @endif
            <div class="brand-upload" data-slot="{{ $slot }}" data-current="{{ \App\Support\Branding::custom($slot) ? getAppSettings($slot.'_image_url') : '' }}">
                <img alt="" src="{{ getAppSettings($slot.'_image_url') }}">
                <div>
                    <label for="brand-{{ $slot }}">{{ $label }}</label>
                    <input id="brand-{{ $slot }}" type="file" accept="image/png,image/jpeg,image/webp" name="{{ $slot }}">
                    @if(\App\Support\Branding::custom($slot))
                        <label class="brand-reset"><input type="checkbox" name="remove[]" value="{{ $slot }}"> {{ __tr('Remove this image on save') }}</label>
                    @endif
                </div>
            </div>
            @if($loop->last)</details>@endif
        @endforeach
        <div class="brand-actions">
            <button type="submit" class="btn btn-primary">{{ __tr('Save branding') }}</button>
            <a href="{{ route('manage.configuration.read', ['pageType' => 'website']) }}">{{ __tr('Edit website content and policies') }}</a>
        </div>
    </form>
</section>
@push('appScripts')
<script>
(() => {
    const form = document.querySelector('#wjBrand form');
    const rows = [...form.querySelectorAll('[data-slot]')];
    function preview() {
        const saved = {};
        rows.forEach(row => {
            const removed = row.querySelector('[type=checkbox]')?.checked;
            saved[row.dataset.slot] = removed ? '' : row.dataset.upload || row.dataset.current;
        });
        function source(slot) {
            const dark = slot.startsWith('dark_theme_');
            const base = slot.replace('dark_theme_', '');
            const types = base === 'favicon' ? ['favicon','small_logo','logo'] :
                base === 'logo' ? ['logo','small_logo'] : ['small_logo','logo','favicon'];
            for (const key of types) {
                const image = dark ? saved['dark_theme_'+key] || saved[key] : saved[key] || saved['dark_theme_'+key];
                if (image) return image;
            }
            return form.dataset.default;
        }
        rows.forEach(row => row.querySelector('img').src = source(row.dataset.slot));
        const wide = form.elements.brand_display.value === 'logo' && !!(saved.logo || saved.dark_theme_logo);
        form.querySelectorAll('[data-preview]').forEach(box => {
            box.querySelector('img').src = source(box.dataset.preview);
            box.querySelector('img').classList.toggle('wide',wide);
            box.querySelector('strong').textContent = wide ? '' : form.elements.name.value;
        });
    }
    rows.forEach(row => {
        const input = row.querySelector('[type=file]');
        const reset = row.querySelector('[type=checkbox]');
        row.addEventListener('change', event => {
            if (event.target === input && reset) reset.checked = false;
            if (reset?.checked) input.value = '';
            if (row.dataset.upload) URL.revokeObjectURL(row.dataset.upload);
            const file = input.files[0];
            input.setCustomValidity(file && file.size > 2097152 ? 'Choose an image up to 2 MB.' : '');
            row.dataset.upload = file && input.validity.valid ? URL.createObjectURL(file) : '';
            preview();
        });
    });
    form.elements.name.addEventListener('input',preview);
    form.elements.brand_display.addEventListener('change',preview);
    preview();
})();
</script>
@endpush
@endsection
