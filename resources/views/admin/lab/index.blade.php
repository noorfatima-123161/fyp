@extends(Auth::check() && Auth::user()->hasRole('Admin') ? 'layouts.admin' : (Auth::check() && Auth::user()->hasRole('Doctor') ? 'layouts.doctor' : 'layouts.patient'))

@section('title', 'Laboratory Management')
@section('header', 'Lab Queue Command')

@php
    $role = 'admin';
    if (Auth::user()->hasRole('Doctor')) {
        $role = 'doctor';
    } elseif (Auth::user()->hasRole('Patient')) {
        $role = 'patient';
    }
@endphp

@section('content')
<div class="max-w-7xl mx-auto space-y-6">
    
    <!-- Top Action bar -->
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold font-outfit text-slate-100 tracking-wide">Clinical Analysis Queue</h2>
            <p class="text-xs text-slate-400 mt-1">Manage active patient laboratory directives, enter medical results, and output PDF reports.</p>
        </div>
        
        @if(Auth::user()->hasAnyRole(['Admin', 'Doctor']))
        <a href="{{ route($role . '.lab.create') }}" 
           class="px-5 py-3 text-xs font-bold text-slate-950 bg-gradient-to-r from-emerald-400 to-sky-400 rounded-xl hover:shadow-[0_0_15px_rgba(16,185,129,0.25)] transition-all hover:scale-[1.02] flex items-center">
            <svg class="h-4 w-4 mr-1.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"></path>
            </svg>
            Request New Test
        </a>
        @endif
    </div>

    <!-- Main Glass Card Container -->
    <div class="bg-slate-900/60 border border-slate-800 rounded-3xl overflow-hidden backdrop-blur-md">
        @if($reports->isEmpty())
            <div class="p-12 text-center">
                <div class="h-12 w-12 rounded-xl bg-slate-950 border border-slate-800 flex items-center justify-center text-slate-500 mx-auto mb-4">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547"></path>
                    </svg>
                </div>
                <h3 class="text-sm font-semibold text-slate-200">No laboratory tests recorded</h3>
                <p class="text-xs text-slate-500 mt-1">There are no diagnostic orders currently logged in the central clinical database.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-800/80">
                    <thead class="bg-slate-950/60">
                        <tr>
                            <th scope="col" class="px-6 py-4 text-left text-[10px] font-bold text-slate-400 uppercase tracking-widest font-mono">Test Profile</th>
                            <th scope="col" class="px-6 py-4 text-left text-[10px] font-bold text-slate-400 uppercase tracking-widest font-mono">Target Patient</th>
                            <th scope="col" class="px-6 py-4 text-left text-[10px] font-bold text-slate-400 uppercase tracking-widest font-mono">Clinician</th>
                            <th scope="col" class="px-6 py-4 text-left text-[10px] font-bold text-slate-400 uppercase tracking-widest font-mono">Status & Results</th>
                            <th scope="col" class="px-6 py-4 text-right text-[10px] font-bold text-slate-400 uppercase tracking-widest font-mono">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-900/60 bg-transparent">
                        @foreach($reports as $report)
                            <tr class="hover:bg-slate-900/40 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center space-x-3">
                                        <div class="h-9 w-9 rounded-lg bg-emerald-500/10 border border-emerald-500/20 flex items-center justify-center text-emerald-400 shadow-[0_0_10px_rgba(16,185,129,0.05)]">
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517"></path>
                                            </svg>
                                        </div>
                                        <div>
                                            <span class="block text-xs font-bold text-slate-200 font-outfit">{{ $report->test_name }}</span>
                                            <span class="block text-[10px] text-slate-500 font-mono">Order ID: #LAB-{{ $report->id }}</span>
                                        </div>
                                    </div>
                                </td>
                                
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div>
                                        <span class="block text-xs font-semibold text-slate-300">{{ $report->patient->user->name }}</span>
                                        <span class="block text-[10px] text-slate-500 font-mono">Record: #HMS-P{{ $report->patient->id }}</span>
                                    </div>
                                </td>
                                
                                <td class="px-6 py-4 whitespace-nowrap text-xs text-slate-400">
                                    Dr. {{ $report->doctor->name }}
                                </td>
                                
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($report->status == 'completed')
                                        @if($report->is_abnormal)
                                            <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-rose-950/40 text-rose-400 border border-rose-500/30">
                                                <span class="h-1.5 w-1.5 rounded-full bg-rose-400 mr-1.5 animate-pulse"></span>
                                                Abnormal Results
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-950/40 text-emerald-400 border border-emerald-500/30">
                                                <span class="h-1.5 w-1.5 rounded-full bg-emerald-400 mr-1.5"></span>
                                                Diagnostic Normal
                                            </span>
                                        @endif
                                    @elseif($report->status == 'pending')
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-amber-950/40 text-amber-400 border border-amber-500/30">
                                            <span class="h-1.5 w-1.5 rounded-full bg-amber-400 mr-1.5 animate-ping"></span>
                                            Awaiting Entry
                                        </span>
                                    @endif
                                </td>
                                
                                <td class="px-6 py-4 whitespace-nowrap text-right text-xs font-semibold">
                                    @if($report->status == 'pending')
                                        @if(Auth::user()->hasAnyRole(['Admin', 'Doctor']))
                                            <a href="{{ route($role . '.lab.edit', $report) }}" 
                                               class="inline-flex items-center text-cyan-400 hover:text-cyan-300 transition-colors">
                                                <span>Process Results</span>
                                                <svg class="h-3.5 w-3.5 ml-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"></path></svg>
                                            </a>
                                        @else
                                            <span class="text-slate-600">Pending processing</span>
                                        @endif
                                    @else
                                        <a href="{{ route($role . '.lab.pdf', $report) }}" 
                                           class="inline-flex items-center text-emerald-400 hover:text-emerald-300 transition-colors">
                                            <svg class="h-3.5 w-3.5 mr-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                                            <span>Download PDF</span>
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

</div>
@endsection
