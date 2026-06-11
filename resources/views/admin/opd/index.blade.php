@extends(Auth::check() && Auth::user()->hasRole('Admin') ? 'layouts.admin' : (Auth::check() && Auth::user()->hasRole('Doctor') ? 'layouts.doctor' : 'layouts.patient'))
@section('title', 'OPD Management')
@section('header', 'OPD Management')

@section('content')
<!-- KPI Row -->
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-5">
    <div class="kpi-card flex items-center space-x-4">
        <div class="kpi-icon bg-blue-100"><svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg></div>
        <div><p class="text-xs text-slate-500 font-medium">Today's OPD</p><p class="text-2xl font-bold text-slate-800">{{ $todayOpdCount }}</p></div>
    </div>
    <div class="kpi-card flex items-center space-x-4">
        <div class="kpi-icon bg-green-100"><svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg></div>
        <div><p class="text-xs text-slate-500 font-medium">This Week</p><p class="text-2xl font-bold text-slate-800">{{ $weekOpdCount }}</p></div>
    </div>
    <div class="kpi-card flex items-center space-x-4">
        <div class="kpi-icon bg-purple-100"><svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg></div>
        <div><p class="text-xs text-slate-500 font-medium">This Month</p><p class="text-2xl font-bold text-slate-800">{{ $monthOpdCount }}</p></div>
    </div>
    <div class="kpi-card flex items-center space-x-4">
        <div class="kpi-icon bg-yellow-100"><svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg></div>
        <div><p class="text-xs text-slate-500 font-medium">Pending</p><p class="text-2xl font-bold text-slate-800">{{ $pendingCount }}</p></div>
    </div>
</div>

<!-- OPD Table -->
<div class="section-card">
    <div class="px-5 py-4 border-b border-slate-100 flex justify-between items-center">
        <h3 class="text-sm font-bold text-slate-800">OPD Appointments (Last 30 Days)</h3>
        <a href="{{ route('admin.appointments.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-xs font-semibold transition-colors">+ New Appointment</a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-xs">
            <thead>
                <tr class="bg-slate-50 text-slate-500 text-[11px] uppercase tracking-wider">
                    <th class="px-4 py-3 text-left font-semibold">#</th>
                    <th class="px-4 py-3 text-left font-semibold">Patient Name</th>
                    <th class="px-4 py-3 text-left font-semibold">Age / Gender</th>
                    <th class="px-4 py-3 text-left font-semibold">Doctor</th>
                    <th class="px-4 py-3 text-left font-semibold">Date</th>
                    <th class="px-4 py-3 text-left font-semibold">Time</th>
                    <th class="px-4 py-3 text-left font-semibold">Status</th>
                    <th class="px-4 py-3 text-left font-semibold">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @forelse($opdAppointments as $i => $appt)
                <tr class="hover:bg-slate-50 transition-colors">
                    <td class="px-4 py-3 text-slate-500">{{ $opdAppointments->firstItem() + $i }}</td>
                    <td class="px-4 py-3 font-semibold text-slate-800">{{ $appt->patient->user->name ?? 'N/A' }}</td>
                    <td class="px-4 py-3 text-slate-500">{{ $appt->patient->age ?? '—' }} / {{ ucfirst($appt->patient->gender ?? '—') }}</td>
                    <td class="px-4 py-3 text-slate-600">Dr. {{ $appt->doctor->name ?? 'N/A' }}</td>
                    <td class="px-4 py-3 text-slate-600">{{ \Carbon\Carbon::parse($appt->appointment_date)->format('d M Y') }}</td>
                    <td class="px-4 py-3 text-slate-600">{{ $appt->appointment_time ? \Carbon\Carbon::parse($appt->appointment_time)->format('h:i A') : '—' }}</td>
                    <td class="px-4 py-3">
                        @if($appt->status == 'confirmed') <span class="status-badge badge-confirmed">Confirmed</span>
                        @elseif($appt->status == 'pending') <span class="status-badge badge-pending">Pending</span>
                        @else <span class="status-badge badge-cancelled">{{ ucfirst($appt->status) }}</span> @endif
                    </td>
                    <td class="px-4 py-3">
                        <a href="{{ route('admin.appointments.show', $appt->id) }}" class="text-blue-600 hover:underline font-medium">View</a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="px-4 py-10 text-center text-slate-400">No OPD appointments found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="px-5 py-3 border-t border-slate-100">{{ $opdAppointments->links() }}</div>
</div>
@endsection
