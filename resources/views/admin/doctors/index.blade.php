@extends(Auth::check() && Auth::user()->hasRole('Admin') ? 'layouts.admin' : (Auth::check() && Auth::user()->hasRole('Doctor') ? 'layouts.doctor' : 'layouts.patient'))

@section('title', 'Doctors Directory')
@section('header', 'Doctors')

@section('content')
<div class="space-y-6">

    <div class="flex justify-between items-center">
        <h2 class="text-xl font-bold text-slate-800">Doctors Directory</h2>
        <button class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-semibold shadow-sm transition-colors">
            + Add New Doctor
        </button>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-slate-100 overflow-hidden">
        <div class="p-5 border-b border-slate-100 bg-white flex justify-between items-center">
            <h3 class="text-sm font-bold text-slate-800">All Registered Doctors</h3>
            <div class="relative">
                <input type="text" placeholder="Search doctors..." class="pl-8 pr-4 py-1.5 text-xs border border-slate-200 rounded-lg focus:outline-none focus:border-blue-500 w-64">
                <svg class="w-4 h-4 text-slate-400 absolute left-2.5 top-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            </div>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 text-slate-500 text-[10px] uppercase tracking-wider">
                        <th class="p-4 font-semibold">Doctor Name</th>
                        <th class="p-4 font-semibold">Specialization</th>
                        <th class="p-4 font-semibold">Contact Details</th>
                        <th class="p-4 font-semibold">Status</th>
                        <th class="p-4 font-semibold text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="text-xs divide-y divide-slate-100">
                    @forelse($doctors as $doctor)
                    <tr class="hover:bg-slate-50 transition-colors">
                        <td class="p-4">
                            <div class="flex items-center space-x-3">
                                <img src="https://ui-avatars.com/api/?name={{ urlencode($doctor->name) }}&background=0A2558&color=fff" class="w-8 h-8 rounded-full">
                                <div>
                                    <p class="font-bold text-slate-800">Dr. {{ $doctor->name }}</p>
                                    <p class="text-[10px] text-slate-500">{{ $doctor->email }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="p-4 text-slate-600 font-medium">General Physician</td> <!-- Placeholder until Department link -->
                        <td class="p-4 text-slate-500">{{ $doctor->phone ?? 'N/A' }}</td>
                        <td class="p-4">
                            @if($doctor->is_active)
                                <span class="px-2 py-1 bg-emerald-50 text-emerald-600 border border-emerald-100 rounded-full text-[10px] font-semibold tracking-wide">Active</span>
                            @else
                                <span class="px-2 py-1 bg-slate-50 text-slate-600 border border-slate-200 rounded-full text-[10px] font-semibold tracking-wide">Inactive</span>
                            @endif
                        </td>
                        <td class="p-4 text-right">
                            <button class="text-blue-500 hover:text-blue-700 font-medium mr-3 text-[11px]">Edit</button>
                            <button class="text-red-500 hover:text-red-700 font-medium text-[11px]">Delete</button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="p-8 text-center text-slate-400 font-medium">No doctors found in the system.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
