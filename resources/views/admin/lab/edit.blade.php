@extends(Auth::check() && Auth::user()->hasRole('Admin') ? 'layouts.admin' : (Auth::check() && Auth::user()->hasRole('Doctor') ? 'layouts.doctor' : 'layouts.patient'))

@section('title', 'Enter Lab Results')
@section('header', 'Process Clinical Sample')

@php
    $role = 'admin';
    if (Auth::user()->hasRole('Doctor')) {
        $role = 'doctor';
    } elseif (Auth::user()->hasRole('Patient')) {
        $role = 'patient';
    }
@endphp

@section('content')
<div class="max-w-3xl mx-auto">
    <!-- Header Back Navigation -->
    <div class="flex items-center justify-between mb-6">
        <a href="{{ route($role . '.lab.index') }}" class="flex items-center text-xs font-semibold text-slate-400 hover:text-emerald-400 transition-colors">
            <svg class="h-4 w-4 mr-1.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Cancel and Return
        </a>
    </div>

    <!-- Main Glass Card Form -->
    <div class="bg-slate-900/60 border border-slate-800 rounded-3xl p-8 backdrop-blur-md relative overflow-hidden">
        
        <div class="mb-6 pb-6 border-b border-slate-800">
            <div class="inline-flex items-center space-x-2 px-3 py-1 rounded-full bg-cyan-950/60 border border-cyan-500/25 mb-3">
                <span class="h-1.5 w-1.5 rounded-full bg-cyan-400"></span>
                <span class="text-[9px] font-bold font-mono text-cyan-400 uppercase tracking-widest">Active Analysis Panel</span>
            </div>
            <h2 class="text-xl font-bold font-outfit text-slate-100">{{ $report->test_name }} Results</h2>
            <p class="text-xs text-slate-400 mt-1">Patient: <strong class="text-slate-200">{{ $report->patient->user->name }}</strong> (Record #HMS-P{{ $report->patient->id }})</p>
        </div>

        <form action="{{ route($role . '.lab.update', $report) }}" method="POST" class="space-y-6">
            @method('PUT')
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Hemoglobin -->
                <div>
                    <label for="hemoglobin" class="block text-[11px] font-semibold text-slate-400 uppercase tracking-wider mb-2">Hemoglobin (g/dL)</label>
                    <input type="number" step="0.1" name="hemoglobin" id="hemoglobin" required 
                           class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-3 text-xs text-slate-100 focus:outline-none focus:border-emerald-500 transition-colors" 
                           placeholder="14.0">
                    <p class="text-[10px] text-slate-500 mt-1.5 font-mono">Reference Range: 12.0 - 16.0</p>
                </div>

                <!-- WBC -->
                <div>
                    <label for="wbc" class="block text-[11px] font-semibold text-slate-400 uppercase tracking-wider mb-2">WBC Count (x10^9/L)</label>
                    <input type="number" step="0.1" name="wbc" id="wbc" required 
                           class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-3 text-xs text-slate-100 focus:outline-none focus:border-emerald-500 transition-colors" 
                           placeholder="7.5">
                    <p class="text-[10px] text-slate-500 mt-1.5 font-mono">Reference Range: 4.5 - 11.0</p>
                </div>

                <!-- Platelets -->
                <div>
                    <label for="platelets" class="block text-[11px] font-semibold text-slate-400 uppercase tracking-wider mb-2">Platelets (x10^9/L)</label>
                    <input type="number" step="1" name="platelets" id="platelets" required 
                           class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-3 text-xs text-slate-100 focus:outline-none focus:border-emerald-500 transition-colors" 
                           placeholder="250">
                    <p class="text-[10px] text-slate-500 mt-1.5 font-mono">Reference Range: 150 - 450</p>
                </div>
            </div>

            <!-- Notes -->
            <div>
                <label for="notes" class="block text-[11px] font-semibold text-slate-400 uppercase tracking-wider mb-2">Technician Remarks & Observations</label>
                <textarea name="notes" id="notes" rows="4" required 
                          class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-3 text-xs text-slate-100 focus:outline-none focus:border-emerald-500 transition-colors" 
                          placeholder="Note sample integrity, visual cell count trends, or immediate clinician routing advisories..."></textarea>
            </div>

            <!-- Info Box -->
            <div class="p-4 rounded-xl bg-emerald-950/20 border border-emerald-800/40 text-emerald-400 text-xs leading-relaxed flex items-start space-x-2">
                <svg class="h-4 w-4 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <span><strong>Automated Analysis</strong>: Saving results triggers our integrated analysis layer. Values falling outside the standard clinical bounds will automatically label the report as "Abnormal" and push emergency alerts to the patient's portal.</span>
            </div>

            <!-- Submit Button -->
            <div class="pt-4">
                <button type="submit" class="w-full py-4 text-xs font-bold text-slate-950 bg-gradient-to-r from-emerald-400 to-sky-400 rounded-xl hover:shadow-[0_0_15px_rgba(16,185,129,0.25)] transition-all hover:scale-[1.01] cursor-pointer">
                    Publish Diagnostics & Generate PDF Vault File
                </button>
            </div>
        </form>

    </div>
</div>
@endsection
