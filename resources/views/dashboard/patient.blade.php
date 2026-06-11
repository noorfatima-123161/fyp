@extends('layouts.patient')

@section('title', 'Patient Dashboard')
@section('header', 'Patient Dashboard')

@section('content')
<div class="space-y-6">

    <!-- KPI ROW -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        
        <!-- Upcoming Appointments -->
        <div class="kpi-card flex items-start space-x-4">
            <div class="p-3 rounded-xl bg-[#8b5cf6] text-white shadow-sm flex-shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
            </div>
            <div class="flex-1">
                <p class="text-[11px] text-slate-500 font-semibold uppercase tracking-wide">Upcoming Appointments</p>
                <h4 class="text-3xl font-bold text-slate-800 mt-1">{{ number_format($upcomingAppointmentsCount) }}</h4>
                <a href="{{ route('patient.appointments.index') }}" class="text-[11px] text-blue-600 font-semibold mt-2 inline-block hover:underline">View all</a>
            </div>
        </div>

        <!-- Medical Records -->
        <div class="kpi-card flex items-start space-x-4">
            <div class="p-3 rounded-xl bg-[#6366f1] text-white shadow-sm flex-shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
            </div>
            <div class="flex-1">
                <p class="text-[11px] text-slate-500 font-semibold uppercase tracking-wide">Medical Records</p>
                <h4 class="text-3xl font-bold text-slate-800 mt-1">{{ number_format($medicalRecordsCount) }}</h4>
                <a href="{{ route('patient.lab.index') }}" class="text-[11px] text-blue-600 font-semibold mt-2 inline-block hover:underline">View all</a>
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
                <a href="{{ route('patient.pharmacy.index') }}" class="text-[11px] text-blue-600 font-semibold mt-2 inline-block hover:underline">View all</a>
            </div>
        </div>

        <!-- Outstanding Bills -->
        <div class="kpi-card flex items-start space-x-4 border-l-4 border-red-500">
            <div class="p-3 rounded-xl bg-[#ef4444] text-white shadow-sm flex-shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <div class="flex-1">
                <p class="text-[11px] text-slate-500 font-semibold uppercase tracking-wide">Outstanding Bills</p>
                <h4 class="text-3xl font-bold text-slate-800 mt-1">₹ {{ number_format($outstandingBills) }}</h4>
                <a href="{{ route('patient.billing.index') }}" class="text-[11px] text-red-500 font-semibold mt-2 inline-block hover:underline">Pay Now</a>
            </div>
        </div>

    </div>

    <!-- MAIN DASHBOARD CONTENT -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        
        <!-- Upcoming Appointments -->
        <div class="section-card p-6 flex flex-col">
            <h3 class="text-[13px] font-bold text-slate-800 mb-5">Upcoming Appointments</h3>
            <div class="flex-1 space-y-4">
                @forelse($upcomingAppointments as $appt)
                <div class="flex items-center justify-between p-3 border border-slate-100 rounded-lg hover:bg-slate-50 transition-colors">
                    <div class="flex items-center space-x-4 w-32">
                        <div>
                            <p class="text-[11px] font-bold text-slate-700">{{ \Carbon\Carbon::parse($appt->appointment_date)->format('d M Y') }}</p>
                            <p class="text-[10px] text-slate-500">{{ \Carbon\Carbon::parse($appt->appointment_time)->format('h:i A') }}</p>
                        </div>
                    </div>
                    <div class="flex items-center space-x-3 flex-1">
                        <img src="https://ui-avatars.com/api/?name={{ urlencode($appt->doctor->name ?? 'Dr') }}&background=f1f5f9&color=64748b" class="w-8 h-8 rounded-full border border-slate-200">
                        <div>
                            <h4 class="text-xs font-bold text-slate-800">Dr. {{ $appt->doctor->name ?? 'N/A' }}</h4>
                            <p class="text-[10px] text-slate-500">OPD - {{ str_pad($appt->queue_number ?? 1, 3, '0', STR_PAD_LEFT) }}</p>
                        </div>
                    </div>
                    <div><a href="#" class="px-3 py-1 bg-teal-50 text-teal-600 rounded text-[10px] font-bold border border-teal-100 hover:bg-teal-100 transition-colors">View Details</a></div>
                </div>
                @empty
                <div class="text-center py-6 text-xs text-slate-400 font-medium border border-dashed border-slate-200 rounded-lg">No upcoming appointments.</div>
                @endforelse
            </div>
            <a href="{{ route('patient.appointments.index') }}" class="text-[11px] text-blue-600 font-semibold mt-4 block hover:underline">View all appointments &rarr;</a>
        </div>

        <!-- Health Summary -->
        <div class="section-card p-6">
            <h3 class="text-[13px] font-bold text-slate-800 mb-5">Health Summary</h3>
            <div class="space-y-4">
                <div class="flex items-center justify-between border-b border-slate-50 pb-2">
                    <div class="flex items-center space-x-3 text-red-500">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path></svg>
                        <span class="text-[11px] font-medium text-slate-600">Blood Group</span>
                    </div>
                    <span class="text-xs font-bold text-slate-800">{{ $healthSummary['Blood Group'] }}</span>
                </div>
                <div class="flex items-center justify-between border-b border-slate-50 pb-2">
                    <div class="flex items-center space-x-3 text-emerald-500">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        <span class="text-[11px] font-medium text-slate-600">Height</span>
                    </div>
                    <span class="text-xs font-bold text-slate-800">{{ $healthSummary['Height'] }}</span>
                </div>
                <div class="flex items-center justify-between border-b border-slate-50 pb-2">
                    <div class="flex items-center space-x-3 text-blue-500">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3"></path></svg>
                        <span class="text-[11px] font-medium text-slate-600">Weight</span>
                    </div>
                    <span class="text-xs font-bold text-slate-800">{{ $healthSummary['Weight'] }}</span>
                </div>
                <div class="flex items-center justify-between border-b border-slate-50 pb-2">
                    <div class="flex items-center space-x-3 text-yellow-500">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                        <span class="text-[11px] font-medium text-slate-600">Allergies</span>
                    </div>
                    <span class="text-xs font-bold text-slate-800">{{ $healthSummary['Allergies'] }}</span>
                </div>
                <div class="flex items-center justify-between pb-2">
                    <div class="flex items-center space-x-3 text-purple-500">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                        <span class="text-[11px] font-medium text-slate-600">Chronic Conditions</span>
                    </div>
                    <span class="text-xs font-bold text-slate-800">{{ $healthSummary['Chronic Conditions'] }}</span>
                </div>
            </div>
            <a href="{{ route('profile.edit') }}" class="text-[11px] text-blue-600 font-semibold mt-4 block hover:underline">View full profile &rarr;</a>
        </div>

        <!-- Recent Prescriptions Table -->
        <div class="section-card p-6">
            <h3 class="text-[13px] font-bold text-slate-800 mb-4">Recent Prescriptions</h3>
            <div class="overflow-x-auto">
                <table class="w-full text-[11px]">
                    <tbody class="divide-y divide-slate-50">
                        @forelse($recentPrescriptions as $rx)
                        <tr>
                            <td class="py-3 text-slate-500 w-24">{{ $rx->created_at->format('d M Y') }}</td>
                            <td class="py-3 font-bold text-slate-800">Dr. {{ $rx->doctor->name ?? 'N/A' }}</td>
                            <td class="py-3 text-slate-500">Prescription #RX-10{{ $rx->id }}</td>
                            <td class="py-3 text-right"><a href="{{ route('patient.pharmacy.index') }}" class="text-blue-600 font-bold hover:underline">View</a></td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="py-4 text-center text-slate-400">No recent prescriptions.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <a href="{{ route('patient.pharmacy.index') }}" class="text-[11px] text-blue-600 font-semibold mt-4 block hover:underline">View all prescriptions &rarr;</a>
        </div>

        <!-- Recent Lab Reports Table -->
        <div class="section-card p-6">
            <h3 class="text-[13px] font-bold text-slate-800 mb-4">Recent Lab Reports</h3>
            <div class="overflow-x-auto">
                <table class="w-full text-[11px]">
                    <tbody class="divide-y divide-slate-50">
                        @forelse($recentLabReports as $lab)
                        <tr>
                            <td class="py-3 text-slate-500 w-24">{{ $lab->created_at->format('d M Y') }}</td>
                            <td class="py-3 font-bold text-slate-800">{{ $lab->test_name ?? 'General Test' }}</td>
                            <td class="py-3 text-right"><a href="{{ route('patient.lab.index') }}" class="text-blue-600 font-bold hover:underline">View</a></td>
                        </tr>
                        @empty
                        <tr><td colspan="3" class="py-4 text-center text-slate-400">No recent lab reports.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <a href="{{ route('patient.lab.index') }}" class="text-[11px] text-blue-600 font-semibold mt-4 block hover:underline">View all reports &rarr;</a>
        </div>

        <!-- Billing Summary -->
        <div class="section-card p-6">
            <h3 class="text-[13px] font-bold text-slate-800 mb-4">Billing Summary</h3>
            <div class="space-y-3 mb-5">
                <div class="flex justify-between items-center text-[11px]">
                    <span class="text-slate-500 font-medium">Total Bills</span>
                    <span class="font-bold text-slate-800">₹ {{ number_format($totalBills) }}</span>
                </div>
                <div class="flex justify-between items-center text-[11px]">
                    <span class="text-slate-500 font-medium">Paid Amount</span>
                    <span class="font-bold text-slate-800">₹ {{ number_format($paidAmount) }}</span>
                </div>
                <div class="flex justify-between items-center text-[11px] pt-3 border-t border-slate-100">
                    <span class="text-slate-600 font-bold">Outstanding</span>
                    <span class="font-bold text-red-500">₹ {{ number_format($outstandingBills) }}</span>
                </div>
            </div>
            <a href="{{ route('patient.billing.index') }}" class="block w-full bg-teal-custom hover:bg-teal-700 text-white text-center py-2 rounded-lg text-[11px] font-bold transition-colors">Pay Now</a>
        </div>

        <!-- Quick Actions & Messages -->
        <div class="section-card p-6">
            <h3 class="text-[13px] font-bold text-slate-800 mb-5 flex justify-between">Quick Actions</h3>
            <div class="grid grid-cols-4 gap-2 text-center mb-6 border-b border-slate-100 pb-6">
                <a href="{{ route('patient.appointments.index') }}" class="group block">
                    <div class="w-10 h-10 mx-auto bg-purple-50 text-purple-600 group-hover:bg-purple-600 group-hover:text-white rounded-xl flex items-center justify-center transition-colors mb-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    </div>
                    <span class="text-[9px] font-semibold text-slate-600">Book Appointment</span>
                </a>
                <a href="{{ route('chat.index') }}" class="group block">
                    <div class="w-10 h-10 mx-auto bg-blue-50 text-blue-600 group-hover:bg-blue-600 group-hover:text-white rounded-xl flex items-center justify-center transition-colors mb-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                    </div>
                    <span class="text-[9px] font-semibold text-slate-600">Consult Online</span>
                </a>
                <a href="{{ route('patient.lab.index') }}" class="group block">
                    <div class="w-10 h-10 mx-auto bg-emerald-50 text-emerald-600 group-hover:bg-emerald-600 group-hover:text-white rounded-xl flex items-center justify-center transition-colors mb-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                    </div>
                    <span class="text-[9px] font-semibold text-slate-600">Download Reports</span>
                </a>
                <a href="{{ route('patient.billing.index') }}" class="group block">
                    <div class="w-10 h-10 mx-auto bg-orange-50 text-orange-600 group-hover:bg-orange-600 group-hover:text-white rounded-xl flex items-center justify-center transition-colors mb-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    </div>
                    <span class="text-[9px] font-semibold text-slate-600">Pay Bills</span>
                </a>
            </div>

            <h3 class="text-[13px] font-bold text-slate-800 mb-4">Messages</h3>
            <div class="space-y-4">
                @foreach($messages as $msg)
                <div class="flex space-x-3">
                    <div class="w-8 h-8 rounded-full bg-purple-100 text-purple-600 flex items-center justify-center flex-shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l3.5-2 3.5 2 3.5-2 3.5 2z"></path></svg>
                    </div>
                    <div class="flex-1">
                        <div class="flex justify-between items-center mb-1">
                            <h4 class="text-[11px] font-bold text-slate-800">{{ $msg['sender'] }}</h4>
                            <span class="text-[9px] text-slate-400">{{ $msg['time'] }}</span>
                        </div>
                        <p class="text-[10px] text-slate-500 leading-relaxed">{{ $msg['text'] }}</p>
                    </div>
                </div>
                @endforeach
            </div>
            <a href="{{ route('chat.index') }}" class="text-[11px] text-blue-600 font-semibold mt-4 block hover:underline">View all messages &rarr;</a>
        </div>

    </div>

</div>
@endsection
