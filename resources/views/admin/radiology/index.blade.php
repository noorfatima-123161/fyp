@extends(Auth::check() && Auth::user()->hasRole('Admin') ? 'layouts.admin' : (Auth::check() && Auth::user()->hasRole('Doctor') ? 'layouts.doctor' : 'layouts.patient'))
@section('title', 'Radiology')
@section('header', 'Radiology')

@section('content')
<div class="grid grid-cols-2 lg:grid-cols-3 gap-4 mb-5">
    <div class="kpi-card flex items-center space-x-4">
        <div class="kpi-icon bg-blue-100"><svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg></div>
        <div><p class="text-xs text-slate-500 font-medium">Total Reports</p><p class="text-2xl font-bold text-slate-800">{{ $totalReports }}</p></div>
    </div>
    <div class="kpi-card flex items-center space-x-4">
        <div class="kpi-icon bg-yellow-100"><svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg></div>
        <div><p class="text-xs text-slate-500 font-medium">Pending</p><p class="text-2xl font-bold text-slate-800">{{ $pendingReports }}</p></div>
    </div>
    <div class="kpi-card flex items-center space-x-4">
        <div class="kpi-icon bg-green-100"><svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg></div>
        <div><p class="text-xs text-slate-500 font-medium">Completed</p><p class="text-2xl font-bold text-slate-800">{{ $doneReports }}</p></div>
    </div>
</div>

<div class="section-card">
    <div class="px-5 py-4 border-b border-slate-100 flex justify-between items-center">
        <h3 class="text-sm font-bold text-slate-800">All Radiology Reports</h3>
        <a href="{{ route('admin.lab.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-xs font-semibold">+ New Report</a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-xs">
            <thead>
                <tr class="bg-slate-50 text-slate-500 text-[11px] uppercase tracking-wider">
                    <th class="px-4 py-3 text-left font-semibold">#</th>
                    <th class="px-4 py-3 text-left font-semibold">Patient</th>
                    <th class="px-4 py-3 text-left font-semibold">Test Name</th>
                    <th class="px-4 py-3 text-left font-semibold">Result</th>
                    <th class="px-4 py-3 text-left font-semibold">Date</th>
                    <th class="px-4 py-3 text-left font-semibold">Status</th>
                    <th class="px-4 py-3 text-left font-semibold">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @forelse($reports as $i => $report)
                <tr class="hover:bg-slate-50">
                    <td class="px-4 py-3 text-slate-500">{{ $reports->firstItem() + $i }}</td>
                    <td class="px-4 py-3 font-semibold text-slate-800">{{ $report->patient->user->name ?? 'N/A' }}</td>
                    <td class="px-4 py-3 text-slate-600">{{ $report->test_name ?? 'N/A' }}</td>
                    <td class="px-4 py-3 text-slate-600">{{ Str::limit($report->result ?? '—', 30) }}</td>
                    <td class="px-4 py-3 text-slate-500">{{ $report->created_at->format('d M Y') }}</td>
                    <td class="px-4 py-3">
                        @if($report->status == 'completed') <span class="status-badge badge-confirmed">Completed</span>
                        @else <span class="status-badge badge-pending">Pending</span> @endif
                    </td>
                    <td class="px-4 py-3">
                        <a href="{{ route('admin.lab.pdf', $report->id) }}" class="text-blue-600 hover:underline font-medium mr-2">PDF</a>
                        <a href="{{ route('admin.lab.edit', $report->id) }}" class="text-slate-500 hover:underline font-medium">Edit</a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="px-4 py-10 text-center text-slate-400">No radiology reports found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="px-5 py-3 border-t border-slate-100">{{ $reports->links() }}</div>
</div>
@endsection
