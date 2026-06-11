@extends(Auth::check() && Auth::user()->hasRole('Admin') ? 'layouts.admin' : (Auth::check() && Auth::user()->hasRole('Doctor') ? 'layouts.doctor' : 'layouts.patient'))
@section('title', 'Human Resources')
@section('header', 'Human Resources')

@section('content')
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-5">
    <div class="kpi-card flex items-center space-x-4">
        <div class="kpi-icon bg-blue-100"><svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg></div>
        <div><p class="text-xs text-slate-500 font-medium">Total Staff</p><p class="text-2xl font-bold text-slate-800">{{ $totalStaff }}</p></div>
    </div>
    <div class="kpi-card flex items-center space-x-4">
        <div class="kpi-icon bg-green-100"><svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0z"></path></svg></div>
        <div><p class="text-xs text-slate-500 font-medium">Doctors</p><p class="text-2xl font-bold text-slate-800">{{ $totalDoctors }}</p></div>
    </div>
    <div class="kpi-card flex items-center space-x-4">
        <div class="kpi-icon bg-yellow-100"><svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg></div>
        <div><p class="text-xs text-slate-500 font-medium">Patients</p><p class="text-2xl font-bold text-slate-800">{{ $totalPatients }}</p></div>
    </div>
    <div class="kpi-card flex items-center space-x-4">
        <div class="kpi-icon bg-purple-100"><svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg></div>
        <div><p class="text-xs text-slate-500 font-medium">Admins</p><p class="text-2xl font-bold text-slate-800">{{ $totalAdmins }}</p></div>
    </div>
</div>

<div class="section-card">
    <div class="px-5 py-4 border-b border-slate-100 flex justify-between items-center">
        <h3 class="text-sm font-bold text-slate-800">All System Users</h3>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-xs">
            <thead>
                <tr class="bg-slate-50 text-slate-500 text-[11px] uppercase tracking-wider">
                    <th class="px-4 py-3 text-left font-semibold">#</th>
                    <th class="px-4 py-3 text-left font-semibold">Name</th>
                    <th class="px-4 py-3 text-left font-semibold">Email</th>
                    <th class="px-4 py-3 text-left font-semibold">Role</th>
                    <th class="px-4 py-3 text-left font-semibold">Joined</th>
                    <th class="px-4 py-3 text-left font-semibold">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @forelse($allStaff as $i => $user)
                <tr class="hover:bg-slate-50">
                    <td class="px-4 py-3 text-slate-500">{{ $allStaff->firstItem() + $i }}</td>
                    <td class="px-4 py-3">
                        <div class="flex items-center space-x-2">
                            <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=1a3a6b&color=fff" class="w-7 h-7 rounded-full">
                            <span class="font-semibold text-slate-800">{{ $user->name }}</span>
                        </div>
                    </td>
                    <td class="px-4 py-3 text-slate-500">{{ $user->email }}</td>
                    <td class="px-4 py-3">
                        @foreach($user->roles as $role)
                            <span class="status-badge bg-blue-50 text-blue-700">{{ $role->name }}</span>
                        @endforeach
                    </td>
                    <td class="px-4 py-3 text-slate-500">{{ $user->created_at->format('d M Y') }}</td>
                    <td class="px-4 py-3"><span class="status-badge badge-confirmed">Active</span></td>
                </tr>
                @empty
                <tr><td colspan="6" class="px-4 py-10 text-center text-slate-400">No users found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="px-5 py-3 border-t border-slate-100">{{ $allStaff->links() }}</div>
</div>
@endsection
