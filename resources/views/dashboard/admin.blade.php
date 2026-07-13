@extends('layouts.admin')
@section('title', 'Dashboard')
@section('header', 'Dashboard')

@push('styles')
<style>
    .trend-up { color: #16a34a; font-size: 11px; font-weight: 600; }
    .trend-down { color: #dc2626; font-size: 11px; font-weight: 600; }
</style>
@endpush

@section('content')
<!-- ===== KPI CARDS ROW ===== -->
<div class="grid grid-cols-2 lg:grid-cols-5 gap-4 mb-5">

    <!-- Total Patients -->
    <div class="kpi-card flex items-center space-x-4">
        <div class="kpi-icon bg-blue-100">
            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
        </div>
        <div>
            <p class="text-xs text-slate-500 font-medium">Total Patients</p>
            <p class="text-2xl font-bold text-slate-800">{{ number_format($patientCount) }}</p>
            <p class="trend-up mt-0.5">↑ 12% from last month</p>
        </div>
    </div>

    <!-- Appointments -->
    <div class="kpi-card flex items-center space-x-4">
        <div class="kpi-icon bg-green-100">
            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
        </div>
        <div>
            <p class="text-xs text-slate-500 font-medium">Appointments</p>
            <p class="text-2xl font-bold text-slate-800">{{ number_format($appointmentCount) }}</p>
            <p class="trend-up mt-0.5">↑ 8% from last month</p>
        </div>
    </div>

    <!-- IPD Patients -->
    <div class="kpi-card flex items-center space-x-4">
        <div class="kpi-icon bg-purple-100">
            <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
        </div>
        <div>
            <p class="text-xs text-slate-500 font-medium">IPD Patients</p>
            <p class="text-2xl font-bold text-slate-800">{{ number_format($ipdCount) }}</p>
            <p class="trend-up mt-0.5">↑ 5% from last month</p>
        </div>
    </div>

    <!-- Today's Revenue -->
    <div class="kpi-card flex items-center space-x-4">
        <div class="kpi-icon bg-yellow-100">
            <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
        </div>
        <div>
            <p class="text-xs text-slate-500 font-medium">Today's Revenue</p>
            <p class="text-2xl font-bold text-slate-800">₹ {{ number_format($todayRevenue) }}</p>
            <p class="trend-up mt-0.5">↑ 18% from yesterday</p>
        </div>
    </div>

    <!-- Lab Tests -->
    <div class="kpi-card flex items-center space-x-4">
        <div class="kpi-icon bg-teal-100">
            <svg class="w-6 h-6 text-teal-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path></svg>
        </div>
        <div>
            <p class="text-xs text-slate-500 font-medium">Lab Tests</p>
            <p class="text-2xl font-bold text-slate-800">{{ number_format($labTestsCount) }}</p>
            <p class="trend-up mt-0.5">↑ 10% from last month</p>
        </div>
    </div>
</div>

<!-- ===== MIDDLE ROW: Charts + Dept OPD ===== -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-4 mb-5">

    <!-- Appointments Overview Chart (2/3 width) -->
    <div class="section-card p-5 lg:col-span-1">
        <h3 class="text-sm font-bold text-slate-800 mb-4">Appointments Overview</h3>
        <canvas id="appointmentsChart" height="180"></canvas>
        <a href="{{ route('admin.appointments.index') }}" class="text-blue-600 text-xs font-semibold mt-3 inline-block hover:underline">View all appointments →</a>
    </div>

    <!-- Patient Distribution Doughnut -->
    <div class="section-card p-5">
        <h3 class="text-sm font-bold text-slate-800 mb-4">Patient Distribution</h3>
        <div class="flex items-center justify-between">
            <canvas id="distributionChart" width="160" height="160"></canvas>
            <div class="space-y-2 ml-4 text-xs">
                <div class="flex items-center space-x-2">
                    <span class="w-3 h-3 rounded-full bg-blue-500 flex-shrink-0"></span>
                    <div>
                        <p class="font-semibold text-slate-700">OPD Patients</p>
                        <p class="text-slate-500">65% ({{ $distribution['OPD'] }})</p>
                    </div>
                </div>
                <div class="flex items-center space-x-2">
                    <span class="w-3 h-3 rounded-full bg-green-500 flex-shrink-0"></span>
                    <div>
                        <p class="font-semibold text-slate-700">IPD Patients</p>
                        <p class="text-slate-500">20% ({{ $distribution['IPD'] }})</p>
                    </div>
                </div>
                <div class="flex items-center space-x-2">
                    <span class="w-3 h-3 rounded-full bg-yellow-400 flex-shrink-0"></span>
                    <div>
                        <p class="font-semibold text-slate-700">Emergency</p>
                        <p class="text-slate-500">10% ({{ $distribution['Emergency'] }})</p>
                    </div>
                </div>
                <div class="flex items-center space-x-2">
                    <span class="w-3 h-3 rounded-full bg-purple-400 flex-shrink-0"></span>
                    <div>
                        <p class="font-semibold text-slate-700">Others</p>
                        <p class="text-slate-500">5% ({{ $distribution['Others'] }})</p>
                    </div>
                </div>
            </div>
        </div>
        <p class="text-xs text-slate-500 mt-3 font-medium">Total Patients: {{ number_format($patientCount) }}</p>
    </div>

    <!-- Department-wise OPD -->
    <div class="section-card p-5">
        <h3 class="text-sm font-bold text-slate-800 mb-4">Department-wise OPD</h3>
        <div class="space-y-2.5">
            @foreach($departments as $dept => $count)
            @php
                $maxCount = max($departments);
                $pct = $maxCount > 0 ? round(($count / $maxCount) * 100) : 0;
                $colors = ['text-blue-600', 'text-green-600', 'text-orange-500', 'text-purple-600', 'text-teal-600', 'text-red-500', 'text-indigo-500'];
                $color = $colors[$loop->index % count($colors)];
            @endphp
            <div class="flex items-center justify-between">
                <span class="text-xs text-slate-600 w-36 truncate">{{ $dept }}</span>
                <span class="text-xs font-bold {{ $color }}">{{ $count }}</span>
            </div>
            @endforeach
        </div>
        <a href="{{ route('admin.reports.index') }}" class="text-blue-600 text-xs font-semibold mt-4 inline-block hover:underline">View full report →</a>
    </div>
</div>

<!-- ===== BOTTOM ROW: Today's Appointments + Recent Transactions ===== -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-4">

    <!-- Today's Appointments Table -->
    <div class="section-card">
        <div class="px-5 py-4 border-b border-slate-100">
            <h3 class="text-sm font-bold text-slate-800">Today's Appointments</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-xs">
                <thead>
                    <tr class="bg-slate-50 text-slate-500 text-[11px] uppercase tracking-wider">
                        <th class="px-4 py-3 text-left font-semibold">#</th>
                        <th class="px-4 py-3 text-left font-semibold">Patient Name</th>
                        <th class="px-4 py-3 text-left font-semibold">Age/Gender</th>
                        <th class="px-4 py-3 text-left font-semibold">Department</th>
                        <th class="px-4 py-3 text-left font-semibold">Doctor</th>
                        <th class="px-4 py-3 text-left font-semibold">Time</th>
                        <th class="px-4 py-3 text-left font-semibold">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($todayAppointments as $i => $appt)
                    <tr class="hover:bg-slate-50 transition-colors">
                        <td class="px-4 py-3 text-slate-500">{{ $i + 1 }}</td>
                        <td class="px-4 py-3 font-semibold text-slate-800">{{ $appt->patient->user->name ?? 'N/A' }}</td>
                        <td class="px-4 py-3 text-slate-500">
                            {{ $appt->patient->age ?? '—' }} / {{ ucfirst($appt->patient->gender ?? '—') }}
                        </td>
                        <td class="px-4 py-3 text-slate-600">{{ $appt->department ?? 'General' }}</td>
                        <td class="px-4 py-3 text-slate-600">Dr. {{ $appt->doctor->name ?? 'N/A' }}</td>
                        <td class="px-4 py-3 text-slate-600">
                            {{ $appt->appointment_time ? \Carbon\Carbon::parse($appt->appointment_time)->format('h:i A') : '—' }}
                        </td>
                        <td class="px-4 py-3">
                            @if($appt->status == 'confirmed')
                                <span class="status-badge badge-confirmed">Confirmed</span>
                            @elseif($appt->status == 'pending')
                                <span class="status-badge badge-pending">Pending</span>
                            @else
                                <span class="status-badge badge-cancelled">{{ ucfirst($appt->status) }}</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="px-4 py-8 text-center text-slate-400 font-medium">No appointments today</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-5 py-3 border-t border-slate-100">
            <a href="{{ route('admin.appointments.index') }}" class="text-blue-600 text-xs font-semibold hover:underline">View all appointments →</a>
        </div>
    </div>

    <!-- Recent Transactions Table -->
    <div class="section-card">
        <div class="px-5 py-4 border-b border-slate-100">
            <h3 class="text-sm font-bold text-slate-800">Recent Transactions</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-xs">
                <thead>
                    <tr class="bg-slate-50 text-slate-500 text-[11px] uppercase tracking-wider">
                        <th class="px-4 py-3 text-left font-semibold">Invoice ID</th>
                        <th class="px-4 py-3 text-left font-semibold">Patient Name</th>
                        <th class="px-4 py-3 text-left font-semibold">Amount</th>
                        <th class="px-4 py-3 text-left font-semibold">Date</th>
                        <th class="px-4 py-3 text-left font-semibold">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($recentTransactions as $inv)
                    <tr class="hover:bg-slate-50 transition-colors">
                        <td class="px-4 py-3">
                            <a href="{{ route('admin.billing.show', $inv->id) }}" class="text-blue-600 font-semibold hover:underline">INV-{{ str_pad($inv->id, 4, '0', STR_PAD_LEFT) }}</a>
                        </td>
                        <td class="px-4 py-3 font-semibold text-slate-800">{{ $inv->patient->user->name ?? 'N/A' }}</td>
                        <td class="px-4 py-3 text-slate-700 font-semibold">₹ {{ number_format($inv->total_amount, 0) }}</td>
                        <td class="px-4 py-3 text-slate-500">{{ $inv->created_at->format('d M Y') }}</td>
                        <td class="px-4 py-3">
                            @if($inv->status == 'paid')
                                <span class="status-badge badge-paid">Paid</span>
                            @elseif($inv->status == 'partial')
                                <span class="status-badge badge-partial">Partial</span>
                            @else
                                <span class="status-badge badge-unpaid">Pending</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="px-4 py-8 text-center text-slate-400 font-medium">No recent transactions</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-5 py-3 border-t border-slate-100">
            <a href="{{ route('admin.billing.index') }}" class="text-blue-600 text-xs font-semibold hover:underline">View all invoices →</a>
        </div>
    </div>
</div>

<!-- ===== SUPPORT TICKETS SECTION ===== -->
<div class="grid grid-cols-1 gap-4 mt-5">
    <div class="section-card">
        <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
            <div class="flex items-center space-x-3">
                <h3 class="text-sm font-bold text-slate-800">Recent Support Tickets</h3>
                @if($openTicketsCount > 0)
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-red-100 text-red-700">{{ $openTicketsCount }} Open</span>
                @endif
            </div>
            <a href="{{ route('admin.support-tickets.index') }}" class="text-blue-600 text-xs font-semibold hover:underline">View all tickets →</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-xs">
                <thead>
                    <tr class="bg-slate-50 text-slate-500 text-[11px] uppercase tracking-wider">
                        <th class="px-4 py-3 text-left font-semibold">#</th>
                        <th class="px-4 py-3 text-left font-semibold">Name</th>
                        <th class="px-4 py-3 text-left font-semibold">Email</th>
                        <th class="px-4 py-3 text-left font-semibold">Reason</th>
                        <th class="px-4 py-3 text-left font-semibold">Status</th>
                        <th class="px-4 py-3 text-left font-semibold">Submitted</th>
                        <th class="px-4 py-3 text-left font-semibold"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($recentTickets as $ticket)
                    <tr class="hover:bg-slate-50 transition-colors">
                        <td class="px-4 py-3 text-slate-500">{{ $ticket->id }}</td>
                        <td class="px-4 py-3 font-semibold text-slate-800">{{ $ticket->name }}</td>
                        <td class="px-4 py-3 text-slate-600">{{ $ticket->email }}</td>
                        <td class="px-4 py-3 text-slate-600">{{ Str::limit($ticket->reason, 30) }}</td>
                        <td class="px-4 py-3">
                            @if($ticket->status == 'responded')
                                <span class="status-badge badge-confirmed">Responded</span>
                            @elseif($ticket->status == 'closed')
                                <span class="status-badge badge-cancelled">Closed</span>
                            @else
                                <span class="status-badge badge-pending">Open</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-slate-500">{{ $ticket->created_at->diffForHumans() }}</td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('admin.support-tickets.show', $ticket->id) }}" class="text-blue-600 text-xs font-semibold hover:underline">View →</a>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="px-4 py-8 text-center text-slate-400 font-medium">No support tickets</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Footer -->
<p class="text-center text-xs text-slate-400 mt-6">© {{ date('Y') }} Hospital Management System. All rights reserved.</p>

@endsection

@push('scripts')
<script>
// Appointments Overview Line Chart
const ctx1 = document.getElementById('appointmentsChart').getContext('2d');
new Chart(ctx1, {
    type: 'line',
    data: {
        labels: {!! json_encode($labels) !!},
        datasets: [
            {
                label: 'Appointments',
                data: {!! json_encode($appointmentsData) !!},
                borderColor: '#2563eb',
                backgroundColor: 'rgba(37,99,235,0.08)',
                tension: 0.4,
                fill: true,
                pointBackgroundColor: '#2563eb',
                pointRadius: 4,
                borderWidth: 2,
            },
            {
                label: 'New Patients',
                data: {!! json_encode($newPatientsData) !!},
                borderColor: '#10b981',
                backgroundColor: 'rgba(16,185,129,0.05)',
                tension: 0.4,
                fill: true,
                pointBackgroundColor: '#10b981',
                pointRadius: 4,
                borderWidth: 2,
            }
        ]
    },
    options: {
        responsive: true,
        maintainAspectRatio: true,
        plugins: {
            legend: {
                position: 'top',
                labels: { font: { size: 10, family: 'Inter' }, boxWidth: 10, padding: 12 }
            }
        },
        scales: {
            x: { grid: { display: false }, ticks: { font: { size: 10 } } },
            y: { beginAtZero: true, grid: { color: '#f1f5f9' }, ticks: { font: { size: 10 } } }
        }
    }
});

// Patient Distribution Doughnut
const ctx2 = document.getElementById('distributionChart').getContext('2d');
new Chart(ctx2, {
    type: 'doughnut',
    data: {
        labels: ['OPD', 'IPD', 'Emergency', 'Others'],
        datasets: [{
            data: [
                {!! $distribution['OPD'] !!},
                {!! $distribution['IPD'] !!},
                {!! $distribution['Emergency'] !!},
                {!! $distribution['Others'] !!}
            ],
            backgroundColor: ['#3b82f6', '#10b981', '#f59e0b', '#a855f7'],
            borderWidth: 0,
            cutout: '70%',
        }]
    },
    options: {
        responsive: false,
        plugins: { legend: { display: false } }
    }
});
</script>
@endpush