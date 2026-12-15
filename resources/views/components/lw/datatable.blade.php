@props([
'url' => null,
'header' => '',
'searchPlaceholder' => null
])
@php
$cardClasses = $attributes->get('lw-card-classes') ?? '';
if (!Illuminate\Support\Str::contains($url, ['http://', 'https://'])) {
    if($url) {
        $url = route($url);
    }
}
@endphp
<div class="card shadow wj-records {{ $cardClasses }}" data-wj-search="{{ $searchPlaceholder ?? __tr('Search records') }}">
    @if($header)
    <h2 class="card-header">
        {{ $header }}
    </h2>
    @endif
    <div class="card-body">
        {{-- Keep this hook for the paginator’s scroll reset. Short lists size to their rows. --}}
        <div class="lw-datatable-fixed-height">
            <table lwDataTable @if($url) data-url="{{ $url }}" @endif {{ $attributes->merge(['class' => 'table table-striped']) }}>
                <thead>
                    <tr>
                        {{ $slot }}
                    </tr>
                </thead>
                <tbody ></tbody>
            </table>
        </div>
    </div>
</div>