@extends(Auth::check() && Auth::user()->hasRole('Admin') ? 'layouts.admin' : (Auth::check() && Auth::user()->hasRole('Doctor') ? 'layouts.doctor' : 'layouts.patient'))
@section('title', 'Reports')
@section('header', 'Reports')

@push('styles')
<style>.chart-container { position: relative; height: 250px; }</style>
@endpush

@section('content')
<!-- KPI Stats -->
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-5">
    <div class="kpi-card flex items-center space-x-4">
        <div class="kpi-icon bg-green-100"><svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg></div>
        <div><p class="text-xs text-slate-500 font-medium">Total Revenue</p><p class="text-2xl font-bold text-slate-800">₹ {{ number_format($totalRevenue, 0) }}</p></div>
    </div>
    <div class="kpi-card flex items-center space-x-4">
        <div class="kpi-icon bg-blue-100"><svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"></path></svg></div>
        <div><p class="text-xs text-slate-500 font-medium">Total Patients</p><p class="text-2xl font-bold text-slate-800">{{ number_format($totalPatients) }}</p></div>
    </div>
    <div class="kpi-card flex items-center space-x-4">
        <div class="kpi-icon bg-purple-100"><svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg></div>
        <div><p class="text-xs text-slate-500 font-medium">Appointments</p><p class="text-2xl font-bold text-slate-800">{{ number_format($totalAppointments) }}</p></div>
    </div>
    <div class="kpi-card flex items-center space-x-4">
        <div class="kpi-icon bg-teal-100"><svg class="w-6 h-6 text-teal-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path></svg></div>
        <div><p class="text-xs text-slate-500 font-medium">Lab Reports</p><p class="text-2xl font-bold text-slate-800">{{ number_format($totalLabReports) }}</p></div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
    <!-- Revenue Chart -->
    <div class="section-card p-5">
        <h3 class="text-sm font-bold text-slate-800 mb-4">Monthly Revenue (Last 6 Months)</h3>
        <div class="chart-container"><canvas id="revenueChart"></canvas></div>
    </div>

    <!-- Dept OPD Breakdown -->
    <div class="section-card p-5">
        <h3 class="text-sm font-bold text-slate-800 mb-4">Department-wise OPD Breakdown</h3>
        <div class="space-y-3">
            @foreach($departments as $dept => $count)
            @php $max = max($departments); $pct = $max > 0 ? round(($count/$max)*100) : 0; @endphp
            <div>
                <div class="flex justify-between text-xs mb-1">
                    <span class="text-slate-600 font-medium">{{ $dept }}</span>
                    <span class="text-slate-800 font-bold">{{ $count }}</span>
                </div>
                <div class="h-2 bg-slate-100 rounded-full overflow-hidden">
                    <div class="h-full bg-blue-500 rounded-full" style="width: {{ $pct }}%"></div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
new Chart(document.getElementById('revenueChart').getContext('2d'), {
    type: 'bar',
    data: {
        labels: {!! json_encode($revenueLabels) !!},
        datasets: [{
            label: 'Revenue (₹)',
            data: {!! json_encode($revenueData) !!},
            backgroundColor: 'rgba(37,99,235,0.8)',
            borderRadius: 6,
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: {
            x: { grid: { display: false }, ticks: { font: { size: 10 } } },
            y: { beginAtZero: true, grid: { color: '#f1f5f9' }, ticks: { font: { size: 10 } } }
        }
    }
});
</script>
@endpush
