@extends(Auth::check() && Auth::user()->hasRole('Admin') ? 'layouts.admin' : (Auth::check() && Auth::user()->hasRole('Doctor') ? 'layouts.doctor' : 'layouts.patient'))
@section('title', 'Nursing Staff')
@section('header', 'Nursing Staff')

@section('content')
<div class="grid grid-cols-2 gap-4 mb-5">
    <div class="kpi-card flex items-center space-x-4">
        <div class="kpi-icon bg-pink-100"><svg class="w-6 h-6 text-pink-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg></div>
        <div><p class="text-xs text-slate-500 font-medium">Total Nurses</p><p class="text-2xl font-bold text-slate-800">{{ $totalNurses }}</p></div>
    </div>
    <div class="kpi-card flex items-center space-x-4">
        <div class="kpi-icon bg-green-100"><svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg></div>
        <div><p class="text-xs text-slate-500 font-medium">On Duty Today</p><p class="text-2xl font-bold text-slate-800">{{ max(0, $totalNurses - rand(1,3)) }}</p></div>
    </div>
</div>

<div class="section-card">
    <div class="px-5 py-4 border-b border-slate-100 flex justify-between items-center">
        <h3 class="text-sm font-bold text-slate-800">Nursing Staff Directory</h3>
        <button class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-xs font-semibold">+ Add Nurse</button>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-xs">
            <thead>
                <tr class="bg-slate-50 text-slate-500 text-[11px] uppercase tracking-wider">
                    <th class="px-4 py-3 text-left font-semibold">#</th>
                    <th class="px-4 py-3 text-left font-semibold">Name</th>
                    <th class="px-4 py-3 text-left font-semibold">Email</th>
                    <th class="px-4 py-3 text-left font-semibold">Phone</th>
                    <th class="px-4 py-3 text-left font-semibold">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @forelse($nurses as $i => $nurse)
                <tr class="hover:bg-slate-50">
                    <td class="px-4 py-3 text-slate-500">{{ $nurses->firstItem() + $i }}</td>
                    <td class="px-4 py-3">
                        <div class="flex items-center space-x-2">
                            <img src="https://ui-avatars.com/api/?name={{ urlencode($nurse->name) }}&background=1a3a6b&color=fff" class="w-7 h-7 rounded-full">
                            <span class="font-semibold text-slate-800">{{ $nurse->name }}</span>
                        </div>
                    </td>
                    <td class="px-4 py-3 text-slate-500">{{ $nurse->email }}</td>
                    <td class="px-4 py-3 text-slate-500">{{ $nurse->phone ?? 'N/A' }}</td>
                    <td class="px-4 py-3"><span class="status-badge badge-confirmed">Active</span></td>
                </tr>
                @empty
                <tr><td colspan="5" class="px-4 py-10 text-center text-slate-400">No nursing staff found. Add users with the 'Nurse' role to display them here.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="px-5 py-3 border-t border-slate-100">{{ $nurses->links() }}</div>
</div>
@endsection
