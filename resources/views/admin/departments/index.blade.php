@extends(Auth::check() && Auth::user()->hasRole('Admin') ? 'layouts.admin' : (Auth::check() && Auth::user()->hasRole('Doctor') ? 'layouts.doctor' : 'layouts.patient'))

@section('title', 'Departments')
@section('header', 'Departments')

@section('content')
<div class="space-y-6">

    <div class="flex justify-between items-center">
        <h2 class="text-xl font-bold text-slate-800">Hospital Departments</h2>
        <button class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-semibold shadow-sm transition-colors">
            + Add Department
        </button>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($departments as $dept)
        <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-100 flex flex-col hover:shadow-md transition-shadow">
            <div class="flex justify-between items-start mb-4">
                <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                    @if($dept->icon)
                        <i class="{{ $dept->icon }} text-xl"></i>
                    @else
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                    @endif
                </div>
                <div class="flex space-x-2">
                    <button class="text-slate-400 hover:text-blue-500 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                    </button>
                    <button class="text-slate-400 hover:text-red-500 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                    </button>
                </div>
            </div>
            
            <h3 class="text-lg font-bold text-slate-800 mb-2">{{ $dept->name }}</h3>
            <p class="text-xs text-slate-500 mb-4 flex-1">{{ $dept->description ?? 'No description available for this department.' }}</p>
            
            <div class="pt-4 border-t border-slate-50 flex justify-between items-center">
                <div class="flex items-center space-x-2">
                    @if($dept->headDoctor)
                        <img src="https://ui-avatars.com/api/?name={{ urlencode($dept->headDoctor->name) }}&background=e2e8f0&color=475569" class="w-6 h-6 rounded-full border border-slate-200">
                        <div class="flex flex-col">
                            <span class="text-[9px] text-slate-400 uppercase tracking-wide">Head of Dept</span>
                            <span class="text-[11px] font-bold text-slate-700">Dr. {{ $dept->headDoctor->name }}</span>
                        </div>
                    @else
                        <div class="w-6 h-6 rounded-full bg-slate-100 border border-slate-200 flex items-center justify-center">
                            <svg class="w-3 h-3 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                        </div>
                        <span class="text-[10px] text-slate-400 italic">No Head Assigned</span>
                    @endif
                </div>
                
                @if($dept->status == 'active')
                    <span class="px-2 py-0.5 bg-emerald-50 text-emerald-600 border border-emerald-100 rounded text-[9px] font-bold uppercase tracking-wider">Active</span>
                @else
                    <span class="px-2 py-0.5 bg-slate-50 text-slate-600 border border-slate-200 rounded text-[9px] font-bold uppercase tracking-wider">Inactive</span>
                @endif
            </div>
        </div>
        @empty
        <div class="col-span-full py-12 text-center bg-white rounded-xl shadow-sm border border-slate-100">
            <svg class="w-12 h-12 text-slate-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
            <h3 class="text-lg font-bold text-slate-700">No Departments Found</h3>
            <p class="text-sm text-slate-500 mt-1">There are no departments configured in the system yet.</p>
            <button class="mt-4 bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-semibold shadow-sm transition-colors">
                Add First Department
            </button>
        </div>
        @endforelse
    </div>
</div>
@endsection
