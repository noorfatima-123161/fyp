@extends(Auth::check() && Auth::user()->hasRole('Admin') ? 'layouts.admin' : (Auth::check() && Auth::user()->hasRole('Doctor') ? 'layouts.doctor' : 'layouts.patient'))

@section('title', 'Request Laboratory Test')
@section('header', 'New Laboratory Directive')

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
            Back to Lab Queue
        </a>
    </div>

    <!-- Main Glass Card Form -->
    <div class="bg-slate-900/60 border border-slate-800 rounded-3xl p-8 backdrop-blur-md relative overflow-hidden">
        
        <div class="mb-6 pb-6 border-b border-slate-800">
            <div class="inline-flex items-center space-x-2 px-3 py-1 rounded-full bg-cyan-950/60 border border-cyan-500/25 mb-3">
                <span class="h-1.5 w-1.5 rounded-full bg-cyan-400"></span>
                <span class="text-[9px] font-bold font-mono text-cyan-400 uppercase tracking-widest">Diagnostic Order Form</span>
            </div>
            <h2 class="text-xl font-bold font-outfit text-slate-100">Initiate Laboratory Request</h2>
            <p class="text-xs text-slate-400 mt-1">Please select the target patient profile, the ordering clinician, and the diagnostic test panel to request.</p>
        </div>

        <form action="{{ route($role . '.lab.store') }}" method="POST" class="space-y-6">
            @csrf

            <!-- Patient Selector -->
            <div>
                <label for="patient_id" class="block text-[11px] font-semibold text-slate-400 uppercase tracking-wider mb-2">Patient Profile</label>
                <div class="relative">
                    <select name="patient_id" id="patient_id" required 
                            class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-3 text-xs text-slate-200 focus:outline-none focus:border-emerald-500 transition-colors appearance-none">
                        <option value="" disabled selected>-- Select Target Patient --</option>
                        @foreach($patients as $patient)
                            <option value="{{ $patient->id }}">{{ $patient->user->name }} (Record #HMS-P{{ $patient->id }})</option>
                        @endforeach
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-slate-400">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </div>
                </div>
                @error('patient_id')
                    <p class="text-xs text-rose-500 mt-1.5">{{ $message }}</p>
                @enderror
            </div>

            <!-- Doctor Selector -->
            <div>
                <label for="doctor_id" class="block text-[11px] font-semibold text-slate-400 uppercase tracking-wider mb-2">Ordering Clinician</label>
                <div class="relative">
                    <select name="doctor_id" id="doctor_id" required 
                            class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-3 text-xs text-slate-200 focus:outline-none focus:border-emerald-500 transition-colors appearance-none">
                        <option value="" disabled selected>-- Select Requesting Doctor --</option>
                        @foreach($doctors as $doctor)
                            <option value="{{ $doctor->id }}">Dr. {{ $doctor->name }} (Spatie Doctor ID #{{ $doctor->id }})</option>
                        @endforeach
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-slate-400">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </div>
                </div>
                @error('doctor_id')
                    <p class="text-xs text-rose-500 mt-1.5">{{ $message }}</p>
                @enderror
            </div>

            <!-- Test Selection -->
            <div>
                <label for="test_name" class="block text-[11px] font-semibold text-slate-400 uppercase tracking-wider mb-2">Diagnostic Test Panel</label>
                <div class="relative">
                    <select name="test_name" id="test_name" required 
                            class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-3 text-xs text-slate-200 focus:outline-none focus:border-emerald-500 transition-colors appearance-none">
                        <option value="" disabled selected>-- Select Diagnostics Panel --</option>
                        <option value="Complete Blood Count (CBC)">Complete Blood Count (CBC)</option>
                        <option value="Comprehensive Metabolic Panel (CMP)">Comprehensive Metabolic Panel (CMP)</option>
                        <option value="Lipid Profile Test">Lipid Profile Test</option>
                        <option value="Thyroid Stimulating Hormone (TSH)">Thyroid Stimulating Hormone (TSH)</option>
                        <option value="Urinalysis">Urinalysis</option>
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-slate-400">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </div>
                </div>
                @error('test_name')
                    <p class="text-xs text-rose-500 mt-1.5">{{ $message }}</p>
                @enderror
            </div>

            <!-- Warning/Note Box -->
            <div class="p-4 rounded-xl bg-cyan-950/20 border border-cyan-800/40 text-cyan-400 text-xs leading-relaxed flex items-start space-x-2">
                <svg class="h-4 w-4 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <span><strong>Order Protocol</strong>: Once created, the test enters the laboratory queue as a pending request. The clinic technician can then access the index table, evaluate the samples, and input results.</span>
            </div>

            <!-- Submit Button -->
            <div class="pt-4">
                <button type="submit" class="w-full py-4 text-xs font-bold text-slate-950 bg-gradient-to-r from-emerald-400 to-sky-400 rounded-xl hover:shadow-[0_0_15px_rgba(16,185,129,0.25)] transition-all hover:scale-[1.01] cursor-pointer">
                    Dispatch Laboratory Directive
                </button>
            </div>
        </form>

    </div>
</div>
@endsection
