@extends(Auth::check() && Auth::user()->hasRole('Admin') ? 'layouts.admin' : (Auth::check() && Auth::user()->hasRole('Doctor') ? 'layouts.doctor' : 'layouts.patient'))
@section('title', 'IPD Management')
@section('header', 'IPD Management')

@section('content')
<!-- KPI Row -->
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-5">
    <div class="kpi-card flex items-center space-x-4">
        <div class="kpi-icon bg-purple-100"><svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg></div>
        <div><p class="text-xs text-slate-500 font-medium">Total Beds</p><p class="text-2xl font-bold text-slate-800">{{ $totalBeds }}</p></div>
    </div>
    <div class="kpi-card flex items-center space-x-4">
        <div class="kpi-icon bg-red-100"><svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg></div>
        <div><p class="text-xs text-slate-500 font-medium">Occupied</p><p class="text-2xl font-bold text-slate-800">{{ $occupiedCount }}</p></div>
    </div>
    <div class="kpi-card flex items-center space-x-4">
        <div class="kpi-icon bg-green-100"><svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg></div>
        <div><p class="text-xs text-slate-500 font-medium">Available</p><p class="text-2xl font-bold text-slate-800">{{ $availableBeds }}</p></div>
    </div>
    <div class="kpi-card flex items-center space-x-4">
        <div class="kpi-icon bg-blue-100"><svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 8v8m-4-5v5m-4-2v2m-2 4h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg></div>
        <div><p class="text-xs text-slate-500 font-medium">Occupancy Rate</p><p class="text-2xl font-bold text-slate-800">{{ $totalBeds > 0 ? round(($occupiedCount/$totalBeds)*100) : 0 }}%</p></div>
    </div>
</div>

<!-- Admitted Patients Table -->
<div class="section-card">
    <div class="px-5 py-4 border-b border-slate-100 flex justify-between items-center">
        <h3 class="text-sm font-bold text-slate-800">Admitted Patients (IPD)</h3>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-xs">
            <thead>
                <tr class="bg-slate-50 text-slate-500 text-[11px] uppercase tracking-wider">
                    <th class="px-4 py-3 text-left font-semibold">#</th>
                    <th class="px-4 py-3 text-left font-semibold">Patient</th>
                    <th class="px-4 py-3 text-left font-semibold">Doctor</th>
                    <th class="px-4 py-3 text-left font-semibold">Bed No.</th>
                    <th class="px-4 py-3 text-left font-semibold">Priority</th>
                    <th class="px-4 py-3 text-left font-semibold">Symptoms</th>
                    <th class="px-4 py-3 text-left font-semibold">Admitted</th>
                    <th class="px-4 py-3 text-left font-semibold">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @forelse($admittedCases as $i => $case)
                <tr class="hover:bg-slate-50">
                    <td class="px-4 py-3 text-slate-500">{{ $admittedCases->firstItem() + $i }}</td>
                    <td class="px-4 py-3 font-semibold text-slate-800">{{ $case->patient->user->name ?? 'N/A' }}</td>
                    <td class="px-4 py-3 text-slate-600">Dr. {{ $case->doctor->name ?? 'N/A' }}</td>
                    <td class="px-4 py-3 text-slate-600">{{ $case->bed->bed_number ?? '—' }}</td>
                    <td class="px-4 py-3">
                        @php $pColor = $case->priority_color; @endphp
                        <span class="status-badge {{ $pColor == 'red' ? 'badge-cancelled' : ($pColor == 'orange' ? 'badge-pending' : 'badge-confirmed') }}">{{ $case->priority }}</span>
                    </td>
                    <td class="px-4 py-3 text-slate-500">{{ Str::limit($case->symptoms, 40) }}</td>
                    <td class="px-4 py-3 text-slate-500">{{ $case->created_at->format('d M Y') }}</td>
                    <td class="px-4 py-3"><span class="status-badge bg-blue-50 text-blue-600">Admitted</span></td>
                </tr>
                @empty
                <tr><td colspan="8" class="px-4 py-10 text-center text-slate-400">No admitted patients currently.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="px-5 py-3 border-t border-slate-100">{{ $admittedCases->links() }}</div>
</div>
@endsection
