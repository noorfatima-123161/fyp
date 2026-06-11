@extends('layouts.doctor')

@section('title', 'Doctor Dashboard')
@section('header', 'Doctor Dashboard')

@section('content')
<div class="space-y-6">

    <!-- KPI ROW -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        
        <!-- Today's Appointments -->
        <div class="kpi-card flex items-start space-x-4">
            <div class="p-3 rounded-xl bg-[#6366f1] text-white shadow-sm flex-shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
            </div>
            <div class="flex-1">
                <p class="text-[11px] text-slate-500 font-semibold uppercase tracking-wide">Today's Appointments</p>
                <h4 class="text-3xl font-bold text-slate-800 mt-1">{{ number_format($todayAppointmentsCount) }}</h4>
                <a href="{{ route('doctor.appointments.index') }}" class="text-[11px] text-blue-600 font-semibold mt-2 inline-block hover:underline">View all</a>
            </div>
        </div>

        <!-- Patients Today -->
        <div class="kpi-card flex items-start space-x-4">
            <div class="p-3 rounded-xl bg-[#0ea5e9] text-white shadow-sm flex-shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
            </div>
            <div class="flex-1">
                <p class="text-[11px] text-slate-500 font-semibold uppercase tracking-wide">Patients Today</p>
                <h4 class="text-3xl font-bold text-slate-800 mt-1">{{ number_format($patientsTodayCount) }}</h4>
                <a href="{{ route('doctor.patients.index') }}" class="text-[11px] text-blue-600 font-semibold mt-2 inline-block hover:underline">View all</a>
            </div>
        </div>

        <!-- Pending Reports -->
        <div class="kpi-card flex items-start space-x-4 border-l-4 border-red-500">
            <div class="p-3 rounded-xl bg-[#ef4444] text-white shadow-sm flex-shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
            </div>
            <div class="flex-1">
                <p class="text-[11px] text-slate-500 font-semibold uppercase tracking-wide">Pending Reports</p>
                <h4 class="text-3xl font-bold text-slate-800 mt-1">{{ number_format($pendingReportsCount) }}</h4>
                <a href="{{ route('doctor.lab.index') }}" class="text-[11px] text-blue-600 font-semibold mt-2 inline-block hover:underline">View all</a>
            </div>
        </div>

        <!-- Prescriptions -->
        <div class="kpi-card flex items-start space-x-4">
            <div class="p-3 rounded-xl bg-[#f59e0b] text-white shadow-sm flex-shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
            </div>
            <div class="flex-1">
                <p class="text-[11px] text-slate-500 font-semibold uppercase tracking-wide">Prescriptions</p>
                <h4 class="text-3xl font-bold text-slate-800 mt-1">{{ number_format($prescriptionsCount) }}</h4>
                <a href="{{ route('doctor.pharmacy.index') }}" class="text-[11px] text-blue-600 font-semibold mt-2 inline-block hover:underline">View all</a>
            </div>
        </div>

    </div>

    <!-- MAIN DASHBOARD CONTENT -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        
        <!-- Today's Schedule -->
        <div class="lg:col-span-5 section-card p-6 flex flex-col h-[400px]">
            <h3 class="text-[13px] font-bold text-slate-800 mb-5">Today's Schedule</h3>
            <div class="flex-1 overflow-y-auto pr-2 space-y-4">
                @forelse($todaysSchedule as $appt)
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-4">
                        <span class="text-[11px] font-bold text-slate-500 w-16">{{ \Carbon\Carbon::parse($appt->appointment_time)->format('h:i A') }}</span>
                        <img src="https://ui-avatars.com/api/?name={{ urlencode($appt->patient->user->name ?? 'P') }}&background=f1f5f9&color=64748b" class="w-8 h-8 rounded-full border border-slate-200">
                        <div>
                            <h4 class="text-xs font-bold text-slate-800">{{ $appt->patient->user->name ?? 'N/A' }}</h4>
                            <p class="text-[10px] text-slate-400">OPD - {{ str_pad($appt->queue_number ?? 1, 3, '0', STR_PAD_LEFT) }}</p>
                        </div>
                    </div>
                    <div>
                        @if(strtolower($appt->status) == 'completed')
                            <span class="status-badge badge-completed">Completed</span>
                        @elseif(strtolower($appt->status) == 'confirmed' || strtolower($appt->status) == 'in progress')
                            <span class="status-badge badge-inprogress">In Progress</span>
                        @else
                            <span class="status-badge badge-upcoming">Upcoming</span>
                        @endif
                    </div>
                </div>
                @empty
                <div class="text-center py-10 text-xs text-slate-400 font-medium">No appointments scheduled for today.</div>
                @endforelse
            </div>
            <a href="{{ route('doctor.appointments.index') }}" class="text-[11px] text-blue-600 font-semibold mt-4 text-center block hover:underline">View full schedule &rarr;</a>
        </div>

        <!-- Patient Overview Chart -->
        <div class="lg:col-span-7 section-card p-6 h-[400px] flex flex-col">
            <h3 class="text-[13px] font-bold text-slate-800 mb-2">Patient Overview</h3>
            <div class="flex-1 flex items-center justify-center relative">
                <div class="absolute inset-0 flex items-center justify-center flex-col z-0 pointer-events-none">
                    <p class="text-[10px] text-slate-500 font-medium">Total Patients</p>
                    <p class="text-3xl font-bold text-slate-800">{{ number_format($totalPatients) }}</p>
                </div>
                <div class="w-64 h-64 z-10"><canvas id="patientOverviewChart"></canvas></div>
                <!-- Legend -->
                <div class="absolute right-0 top-1/2 transform -translate-y-1/2 space-y-4">
                    <div class="flex items-center space-x-2"><div class="w-3 h-3 rounded-full bg-[#3b82f6]"></div><div class="text-[11px]"><span class="font-bold text-slate-700 block">OPD</span><span class="text-slate-400">{{ round(($distribution['OPD']/$totalPatients)*100) }}% ({{ $distribution['OPD'] }})</span></div></div>
                    <div class="flex items-center space-x-2"><div class="w-3 h-3 rounded-full bg-[#10b981]"></div><div class="text-[11px]"><span class="font-bold text-slate-700 block">IPD</span><span class="text-slate-400">{{ round(($distribution['IPD']/$totalPatients)*100) }}% ({{ $distribution['IPD'] }})</span></div></div>
                    <div class="flex items-center space-x-2"><div class="w-3 h-3 rounded-full bg-[#f59e0b]"></div><div class="text-[11px]"><span class="font-bold text-slate-700 block">Emergency</span><span class="text-slate-400">{{ round(($distribution['Emergency']/$totalPatients)*100) }}% ({{ $distribution['Emergency'] }})</span></div></div>
                    <div class="flex items-center space-x-2"><div class="w-3 h-3 rounded-full bg-[#8b5cf6]"></div><div class="text-[11px]"><span class="font-bold text-slate-700 block">Others</span><span class="text-slate-400">{{ round(($distribution['Others']/$totalPatients)*100) }}% ({{ $distribution['Others'] }})</span></div></div>
                </div>
            </div>
        </div>

        <!-- Recent Patients Table -->
        <div class="lg:col-span-6 section-card p-6">
            <h3 class="text-[13px] font-bold text-slate-800 mb-4">Recent Patients</h3>
            <div class="overflow-x-auto">
                <table class="w-full text-[11px]">
                    <thead>
                        <tr class="text-slate-400 text-left border-b border-slate-100">
                            <th class="pb-3 font-semibold">Patient Name</th>
                            <th class="pb-3 font-semibold">Age / Gender</th>
                            <th class="pb-3 font-semibold">Visit Type</th>
                            <th class="pb-3 font-semibold">Time</th>
                            <th class="pb-3 font-semibold">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @forelse($recentPatients as $pt)
                        <tr>
                            <td class="py-3 font-bold text-slate-800">{{ $pt->patient->user->name ?? 'N/A' }}</td>
                            <td class="py-3 text-slate-500">
                                {{ $pt->patient->dob ? \Carbon\Carbon::parse($pt->patient->dob)->age : 'N/A' }} / 
                                {{ ucfirst($pt->patient->gender ?? 'N/A') }}
                            </td>
                            <td class="py-3 text-slate-500">OPD</td>
                            <td class="py-3 text-slate-500">{{ \Carbon\Carbon::parse($pt->appointment_time)->format('h:i A') }}</td>
                            <td class="py-3"><a href="{{ route('doctor.patients.show', $pt->patient_id) }}" class="text-blue-600 font-bold hover:underline">View</a></td>
                        </tr>
                        @empty
                        <tr><td colspan="5" class="py-4 text-center text-slate-400">No recent patients.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <a href="{{ route('doctor.patients.index') }}" class="text-[11px] text-blue-600 font-semibold mt-4 block hover:underline">View all patients &rarr;</a>
        </div>

        <!-- Recent Prescriptions Table -->
        <div class="lg:col-span-6 section-card p-6">
            <h3 class="text-[13px] font-bold text-slate-800 mb-4">Recent Prescriptions</h3>
            <div class="overflow-x-auto">
                <table class="w-full text-[11px]">
                    <tbody class="divide-y divide-slate-50">
                        @forelse($recentPrescriptions as $rx)
                        <tr>
                            <td class="py-3 flex items-center space-x-2">
                                <div class="w-6 h-6 bg-blue-50 text-blue-600 rounded flex items-center justify-center"><svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg></div>
                                <span class="font-bold text-slate-800">{{ $rx->patient->user->name ?? 'N/A' }}</span>
                            </td>
                            <td class="py-3 text-slate-500">Prescription #RX-10{{ $rx->id }}</td>
                            <td class="py-3 text-slate-500 text-right">{{ $rx->created_at->format('d M Y') }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="3" class="py-4 text-center text-slate-400">No recent prescriptions.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <a href="{{ route('doctor.pharmacy.index') }}" class="text-[11px] text-blue-600 font-semibold mt-4 block hover:underline">View all prescriptions &rarr;</a>
        </div>

        <!-- Quick Actions & Messages Row -->
        <div class="lg:col-span-6 section-card p-6">
            <h3 class="text-[13px] font-bold text-slate-800 mb-5">Quick Actions</h3>
            <div class="grid grid-cols-4 gap-4 text-center">
                <a href="{{ route('doctor.pharmacy.create-prescription') }}" class="group block">
                    <div class="w-12 h-12 mx-auto bg-blue-50 text-blue-600 group-hover:bg-blue-600 group-hover:text-white rounded-xl flex items-center justify-center transition-colors mb-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    </div>
                    <span class="text-[10px] font-semibold text-slate-600">New Prescription</span>
                </a>
                <a href="{{ route('doctor.lab.create') }}" class="group block">
                    <div class="w-12 h-12 mx-auto bg-purple-50 text-purple-600 group-hover:bg-purple-600 group-hover:text-white rounded-xl flex items-center justify-center transition-colors mb-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path></svg>
                    </div>
                    <span class="text-[10px] font-semibold text-slate-600">Request Lab Test</span>
                </a>
                <a href="{{ route('doctor.appointments.index') }}" class="group block">
                    <div class="w-12 h-12 mx-auto bg-green-50 text-green-600 group-hover:bg-green-600 group-hover:text-white rounded-xl flex items-center justify-center transition-colors mb-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                    </div>
                    <span class="text-[10px] font-semibold text-slate-600">Appointments</span>
                </a>
                <a href="{{ route('doctor.patients.index') }}" class="group block">
                    <div class="w-12 h-12 mx-auto bg-blue-50 text-blue-600 group-hover:bg-blue-600 group-hover:text-white rounded-xl flex items-center justify-center transition-colors mb-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    </div>
                    <span class="text-[10px] font-semibold text-slate-600">Patient History</span>
                </a>
            </div>
        </div>

        <div class="lg:col-span-6 section-card p-6">
            <h3 class="text-[13px] font-bold text-slate-800 mb-4">Messages</h3>
            <div class="space-y-4">
                @foreach($messages as $msg)
                <div class="flex space-x-3 border-b border-slate-50 pb-4 last:border-0">
                    <div class="w-8 h-8 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center flex-shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                    </div>
                    <div class="flex-1">
                        <div class="flex justify-between items-center mb-1">
                            <h4 class="text-[11px] font-bold text-slate-800">{{ $msg['sender'] }}</h4>
                            <span class="text-[10px] text-slate-400">{{ $msg['time'] }}</span>
                        </div>
                        <p class="text-[11px] text-slate-500 leading-relaxed">{{ $msg['text'] }}</p>
                    </div>
                </div>
                @endforeach
            </div>
            <a href="{{ route('chat.index') }}" class="text-[11px] text-blue-600 font-semibold mt-2 block hover:underline">View all messages &rarr;</a>
        </div>

    </div>

</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('patientOverviewChart').getContext('2d');
        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: ['OPD', 'IPD', 'Emergency', 'Others'],
                datasets: [{
                    data: [{{ $distribution['OPD'] }}, {{ $distribution['IPD'] }}, {{ $distribution['Emergency'] }}, {{ $distribution['Others'] }}],
                    backgroundColor: ['#3b82f6', '#10b981', '#f59e0b', '#8b5cf6'],
                    borderWidth: 0,
                    cutout: '75%'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: { enabled: true }
                }
            }
        });
    });
</script>
@endpush
