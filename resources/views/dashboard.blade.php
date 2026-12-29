@extends('layouts.app', ['title' => __tr('Dashboard')])
@section('content')
@php
    $useQueue = getAppSettings('enable_queue_jobs_for_campaigns');
    $scheduler = $useQueue ? (getAppSettings('queue_setup_done_at') || getAppSettings('queue_setup_using_artisan_at'))
        : (getAppSettings('cron_setup_done_at') || getAppSettings('cron_setup_using_artisan_at'));
    $setup = route('manage.configuration.read', ['pageType'=>'other']);
    $steps = [
        [__tr('Business profile'), __tr('Name and branding'), 'store', route('central.branding'), \App\Support\Branding::custom('logo') || \App\Support\Branding::custom('dark_theme_logo')],
        [__tr('Background jobs'), $useQueue ? __tr('Queue worker') : __tr('Campaign scheduler'), 'clock-3', $setup, $scheduler],
        [__tr('Real-time chat'), __tr('Pusher integration'), 'messages-square', $setup, (bool)getAppSettings('pusher_app_id')],
        [__tr('Vendors'), ($totalVendors ? __tr('Manage accounts') : __tr('Add your first vendor')), 'users', route('central.vendors'), $totalVendors > 0],
    ];
    $done = count(array_filter($steps, fn($step) => $step[4]));
    $stats = [
        ['Vendors', $totalVendors, 'store', __tr('Active vendors'), $totalActiveVendors],
        ['Contacts', $totalContacts, 'contact-round', __tr('Across all vendors'), null],
        ['Campaigns', $totalCampaigns, 'megaphone', __tr('All campaigns'), null],
        ['Messages processed', $totalMessagesProcessed, 'send', __tr('In queue'), $messagesInQueue],
    ];
@endphp
<main class="wj-board">
    <div class="wj-intro">
        <h1>{{ __tr('Dashboard') }}</h1>
        <a class="wj-pill wj-lime" href="{{ route('central.vendors') }}"><svg class="ji"><use href="#j-users"/></svg>{{ __tr('Manage vendors') }}</a>
    </div>
    <div class="wj-overview">
        @foreach($stats as [$label,$value,$icon,$detail,$subtotal])
            <article class="wj-total">
                <div><span class="wj-chip"><svg class="ji"><use href="#j-{{ $icon }}"/></svg></span><h2>{{ __tr($label) }}</h2></div>
                <strong>{{ number_format($value) }}</strong>
                <small>@if(!is_null($subtotal))<b>{{ number_format($subtotal) }}</b> @endif{{ $detail }}</small>
            </article>
        @endforeach
    </div>
    <div class="wj-dashboard-grid">
        <section class="wj-panel wj-growth">
            <div class="wj-panel-heading">
                <div><h2>{{ __tr('Vendor registrations') }}</h2><small>{{ __tr('New vendors by month') }}</small></div>
                <select id="wjRange" aria-label="{{ __tr('Reporting period') }}">
                    <option value="12">{{ __tr('Last 12 months') }}</option>
                    <option value="6">{{ __tr('Last 6 months') }}</option>
                    <option value="3">{{ __tr('Last 3 months') }}</option>
                </select>
            </div>
            <div class="wj-chart">
                <canvas id="lwNewVendorRegistrationGraph" role="img" aria-label="{{ __tr('New vendor registrations') }}"></canvas>
                <div class="wj-empty-chart" hidden><svg class="ji"><use href="#j-chart-no-axes-combined"/></svg>{{ __tr('No registrations in this period') }}</div>
            </div>
            <div class="wj-period-total" aria-live="polite"><i></i>{{ __tr('New vendors') }} <b id="wjPeriodCount"></b></div>
        </section>
        <section class="wj-panel wj-setup">
            <div class="wj-panel-heading">
                <div><h2>{{ __tr('Workspace setup') }}</h2><small>{{ __tr('Configuration checklist') }}</small></div>
                <div class="wj-progress" style="--done:{{ $done * 25 }}%"><b>{{ $done }}/4</b></div>
            </div>
            @foreach($steps as [$label, $detail, $icon, $link, $complete])
            <a class="wj-step" href="{{ $link }}">
                <span class="wj-chip"><svg class="ji"><use href="#j-{{ $icon }}"/></svg></span>
                <span><strong>{{ $label }}</strong><small>{{ $detail }}</small></span>
                @if($complete)
                    <svg class="ji wj-ready" role="img" aria-label="{{ __tr('Configured') }}"><use href="#j-circle-check"/></svg>
                @else
                    <span class="wj-needed">{{ __tr('Set up') }}</span>
                @endif
                <svg class="ji"><use href="#j-chevron-right"/></svg>
            </a>
            @endforeach
        </section>
    </div>
    <section class="wj-panel wj-latest">
        <div class="wj-panel-heading">
            <h2>{{ __tr('Recent vendors') }}</h2>
            <a href="{{ route('central.vendors') }}">{{ __tr('View all') }} <svg class="ji"><use href="#j-arrow-up-right"/></svg></a>
        </div>
        @if(count($newVendors))
        <div class="table-responsive">
            <table class="table align-items-center">
                <thead><tr><th>{{ __tr('Vendor') }}</th><th>{{ __tr('Registered on') }}</th><th>{{ __tr('Status') }}</th></tr></thead>
                <tbody>
                @foreach($newVendors as $newVendor)
                <tr>
                    <th><a href="{{ route('vendor.dashboard',['vendorIdOrUid'=>$newVendor->_uid]) }}">{{ $newVendor->title }}</a></th>
                    <td>{{ formatDate($newVendor->created_at) }}</td>
                    <td><span class="badge">{{ configItem("status_codes." . $newVendor->status) }}</span></td>
                </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="wj-blank"><span class="wj-chip"><svg class="ji"><use href="#j-store"/></svg></span>
        <div><strong>{{ __tr('No vendors yet') }}</strong><small>{{ __tr('New vendors will appear here when they register.') }}</small></div>
        <a class="wj-pill wj-dark" href="{{ route('central.vendors') }}#addVendorModal"><svg class="ji"><use href="#j-plus"/></svg>{{ __tr('Add vendor') }}</a></div>
        @endif
    </section>
    @include('layouts.footers.auth')
</main>
@endsection
@push('js')
<?= __yesset(['dist/js/dashboard.js'],true)?>
@endpush
@push('appScripts')
<script>
(() => {
 const months = @json(array_values(array_pluck($vendorRegistrations, 'month_name')));
 const counts = @json(array_values(array_pluck($vendorRegistrations, 'vendors_count'))).map(Number);
 const canvas = document.getElementById('lwNewVendorRegistrationGraph');
 const range = document.getElementById('wjRange');
 let chart;
 function showRange(){
    const span = Number(range.value), values = counts.slice(-span);
    const total = values.reduce((a,b)=>a+b,0);
    document.getElementById('wjPeriodCount').textContent=total.toLocaleString();
    document.querySelector('.wj-empty-chart').hidden=total>0;
    if(chart) chart.destroy();
    const colors=getComputedStyle(canvas);
    const ticks={color:colors.getPropertyValue('--quiet'),font:{size:11},padding:9,maxRotation:0};
    chart=new Chart(canvas.getContext('2d'),{
      type:'line',
      data:{labels:months.slice(-span),datasets:[{
        label:@json(__tr('New vendors')),data:values,tension:0.28,pointRadius:total?3:0,
        borderWidth:2.5,borderColor:'#31945e',backgroundColor:'#42bd7820',pointHoverRadius:5,fill:true,
      }]},
      options:{responsive:true,maintainAspectRatio:false,animation:false,
        plugins:{legend:{display:false}},interaction:{intersect:false,mode:'index'},
        scales:{y:{beginAtZero:true,suggestedMax:4,ticks:{...ticks,precision:0,maxTicksLimit:6},grid:{color:colors.getPropertyValue('--line'),drawTicks:false}},
        x:{ticks,grid:{display:false}}}
      }
    });
 }
 range.onchange=showRange;
 showRange();
})();
</script>
@endpush
