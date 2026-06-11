@extends(Auth::check() && Auth::user()->hasRole('Admin') ? 'layouts.admin' : (Auth::check() && Auth::user()->hasRole('Doctor') ? 'layouts.doctor' : 'layouts.patient'))

@section('title', 'ER Triage & Ward Board')
@section('header', 'Emergency Management Room')

@section('content')
<div class="space-y-8">

    <!-- ROOM/BED OCCUPANCY DASHBOARD -->
    <div class="bg-gray-900/60 backdrop-blur-xl border border-gray-700/50 rounded-2xl p-6 shadow-2xl relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-br from-cyan-500/5 to-blue-500/5 z-0"></div>
        <div class="relative z-10">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 border-b border-gray-700/50 pb-4 gap-4">
                <div class="flex items-center">
                    <span class="h-3 w-3 rounded-full bg-cyan-400 animate-pulse mr-3"></span>
                    <h2 class="text-2xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-cyan-400 to-blue-400 font-orbitron tracking-wider">Ward Occupancy Grid</h2>
                </div>
                
                <div class="flex items-center gap-4">
                    <div class="flex gap-2 text-sm font-semibold">
                        <div class="px-3 py-1.5 bg-gray-800/80 rounded-lg border border-gray-700 text-gray-300 shadow-inner">Total: <span class="text-white">{{ $stats['total'] }}</span></div>
                        <div class="px-3 py-1.5 bg-red-900/30 rounded-lg border border-red-500/30 text-red-400 shadow-inner">Occupied: <span class="text-white">{{ $stats['occupied'] }}</span></div>
                        <div class="px-3 py-1.5 bg-emerald-900/30 rounded-lg border border-emerald-500/30 text-emerald-400 shadow-inner">Available: <span class="text-white">{{ $stats['available'] }}</span></div>
                    </div>
                </div>
            </div>

            <!-- Add Bed Form -->
            <form action="{{ request()->is('*admin*') ? route('admin.emergency.beds.store') : route('doctor.emergency.beds.store') }}" method="POST" class="mb-6 flex flex-wrap gap-3 items-end p-4 bg-gray-800/40 rounded-xl border border-gray-700/50">
                @csrf
                <div>
                    <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-1">Bed/Room Number</label>
                    <input type="text" name="bed_number" required placeholder="e.g. ICU-01" class="w-40 bg-gray-900 text-white border border-gray-700 rounded-lg px-3 py-1.5 text-sm focus:ring-1 focus:ring-cyan-500 focus:border-cyan-500 outline-none">
                </div>
                <div>
                    <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-1">Ward Type</label>
                    <select name="ward_type" required class="w-40 bg-gray-900 text-white border border-gray-700 rounded-lg px-3 py-1.5 text-sm focus:ring-1 focus:ring-cyan-500 outline-none">
                        <option value="Emergency">Emergency</option>
                        <option value="ICU">ICU</option>
                        <option value="General">General</option>
                        <option value="Private">Private</option>
                    </select>
                </div>
                <button type="submit" class="bg-cyan-600 hover:bg-cyan-500 text-white px-4 py-1.5 rounded-lg text-sm font-semibold transition-colors">
                    + Add New Bed
                </button>
            </form>

            <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-4">
                @forelse($beds as $bed)
                    @php
                        $isOccupied = $bed->status === 'occupied';
                        $bgClass = $isOccupied ? 'bg-red-500/10 border-red-500/40 hover:border-red-500/60' : 'bg-emerald-500/10 border-emerald-500/40 hover:border-emerald-500/60';
                        $iconColor = $isOccupied ? 'text-red-400' : 'text-emerald-400';
                        $statusText = $isOccupied ? 'Occupied' : 'Available';
                        $patientName = $isOccupied && $bed->emergencyCase ? $bed->emergencyCase->patient->user->name : null;
                    @endphp
                    <div class="flex flex-col p-4 rounded-xl border {{ $bgClass }} transition-all duration-300 shadow-lg backdrop-blur-md group hover:-translate-y-1 relative">
                        <!-- Delete Button (only if available) -->
                        @if(!$isOccupied)
                        <form action="{{ request()->is('*admin*') ? route('admin.emergency.beds.destroy', $bed) : route('doctor.emergency.beds.destroy', $bed) }}" method="POST" class="absolute -top-2 -right-2 opacity-0 group-hover:opacity-100 transition-opacity z-10" onsubmit="return confirm('Remove this bed from the ward?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="bg-red-600 hover:bg-red-500 text-white rounded-full p-1 shadow-md">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12"></path></svg>
                            </button>
                        </form>
                        @endif

                        <div class="flex justify-between items-start mb-2">
                            <span class="text-white font-bold font-orbitron">{{ $bed->bed_number }}</span>
                            <svg class="w-5 h-5 {{ $iconColor }} group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                @if($isOccupied)
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                @else
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                @endif
                            </svg>
                        </div>
                        <div class="text-[10px] uppercase tracking-wider font-semibold {{ $iconColor }} mb-1">{{ $statusText }}</div>
                        @if($patientName)
                            <div class="text-xs text-gray-300 truncate mt-auto pt-2 border-t border-gray-700/50 font-medium" title="{{ $patientName }}">{{ $patientName }}</div>
                        @else
                            <div class="text-xs text-gray-500 mt-auto pt-2 border-t border-gray-700/50">Ready for intake</div>
                        @endif
                    </div>
                @empty
                    <div class="col-span-full text-center py-6 text-gray-500">No beds configured in the system.</div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- QUICK INTAKE FORM -->
    <div class="bg-gray-900/60 backdrop-blur-xl border border-rose-500/30 rounded-2xl p-6 shadow-[0_0_15px_rgba(244,63,94,0.1)] relative">
        <h3 class="text-lg font-bold text-rose-400 mb-4 font-orbitron tracking-wide">Rapid Patient Intake</h3>
        <form action="{{ route('admin.emergency.store') }}" method="POST" class="flex flex-wrap items-end gap-4">
            @csrf
            
            <div class="flex-1 min-w-[200px]">
                <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-1.5">Patient Select</label>
                <select name="patient_id" required class="w-full bg-gray-800 text-white border border-gray-700 rounded-xl px-4 py-2 focus:ring-2 focus:ring-rose-500 focus:border-transparent transition-all">
                    <option value="">Select Patient...</option>
                    @foreach($patients as $p)
                        <option value="{{ $p->id }}">{{ $p->user->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="w-40">
                <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-1.5">Triage Priority</label>
                <select name="priority" required class="w-full bg-gray-800 text-white border border-gray-700 rounded-xl px-4 py-2 focus:ring-2 focus:ring-rose-500 focus:border-transparent transition-all font-semibold">
                    <option value="P1" class="text-rose-400">P1 - Critical</option>
                    <option value="P2" class="text-orange-400">P2 - Urgent</option>
                    <option value="P3" class="text-yellow-400">P3 - Stable</option>
                </select>
            </div>

            <div class="flex-1 min-w-[300px]">
                <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-1.5">Chief Complaint / Symptoms</label>
                <input type="text" name="symptoms" required placeholder="e.g. Severe chest pain, unresponsive..." class="w-full bg-gray-800 text-white border border-gray-700 rounded-xl px-4 py-2 focus:ring-2 focus:ring-rose-500 focus:border-transparent transition-all">
            </div>

            <button type="submit" class="bg-gradient-to-r from-rose-500 to-red-600 hover:from-rose-400 hover:to-red-500 text-white px-8 py-2.5 rounded-xl font-bold shadow-lg shadow-rose-500/30 transform hover:-translate-y-0.5 transition-all">
                ADMIT PATIENT
            </button>
        </form>
    </div>

    <!-- TRIAGE BOARD GRID -->
    <div>
        <h3 class="text-lg font-bold text-gray-300 mb-4 font-orbitron tracking-wide border-b border-gray-700 pb-2">Active Emergency Cases</h3>
        
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6 mt-4">
            @forelse($cases as $case)
                @php
                    $borderColor = $case->priority == 'P1' ? 'border-rose-500' : ($case->priority == 'P2' ? 'border-orange-500' : 'border-yellow-400');
                    $badgeBg = $case->priority == 'P1' ? 'bg-rose-500/20 text-rose-400 border-rose-500/50' : ($case->priority == 'P2' ? 'bg-orange-500/20 text-orange-400 border-orange-500/50' : 'bg-yellow-400/20 text-yellow-400 border-yellow-400/50');
                @endphp
                <div class="bg-gray-800/80 backdrop-blur-md rounded-2xl border border-gray-700 shadow-xl overflow-hidden transform transition duration-300 hover:-translate-y-1 hover:shadow-2xl flex flex-col relative">
                    <!-- Priority Line -->
                    <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-transparent via-{{ explode('-', $borderColor)[1] }}-500 to-transparent opacity-80"></div>

                    <!-- Card Header -->
                    <div class="p-5 border-b border-gray-700 flex justify-between items-start bg-gray-900/40">
                        <div>
                            <h3 class="text-lg font-bold text-white mb-1">{{ $case->patient->user->name }}</h3>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-[10px] font-bold uppercase tracking-wider border {{ $badgeBg }} shadow-sm">
                                {{ $case->priority }} Priority
                            </span>
                        </div>
                        <span class="text-[11px] text-gray-500 font-mono bg-gray-900 px-2 py-1 rounded-md border border-gray-700/50">{{ $case->created_at->diffForHumans() }}</span>
                    </div>

                    <!-- Card Body -->
                    <div class="p-5 flex-1 flex flex-col">
                        <p class="text-sm text-gray-300 mb-6 flex-1 leading-relaxed">{{ $case->symptoms }}</p>

                        <div class="space-y-3 mt-auto">
                            <!-- Bed Info -->
                            <div class="flex items-center justify-between p-2.5 bg-gray-900/50 rounded-xl border border-gray-700/50">
                                <div class="flex items-center text-sm">
                                    <svg class="w-4 h-4 text-cyan-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                                    <span class="font-semibold text-gray-200 font-orbitron">{{ $case->bed->bed_number ?? 'No Bed' }}</span>
                                </div>
                                <span class="text-[10px] bg-gray-800 text-gray-400 px-2 py-1 rounded uppercase tracking-wider font-bold">{{ $case->bed->ward_type ?? 'N/A' }}</span>
                            </div>

                            <!-- Doctor Info -->
                            <div class="flex items-center p-2.5 bg-gray-900/50 rounded-xl border border-gray-700/50 text-sm text-gray-300">
                                <svg class="w-4 h-4 text-indigo-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                {{ $case->doctor ? 'Dr. '.$case->doctor->name : 'Unassigned' }}
                            </div>
                        </div>
                    </div>

                    <!-- Card Footer Actions -->
                    <div class="bg-gray-900/80 px-5 py-4 border-t border-gray-700 flex justify-between items-center">
                        <a href="#" class="text-cyan-400 hover:text-cyan-300 text-xs font-bold uppercase tracking-wider transition-colors">Review Vitals</a>
                        
                        @if($case->status !== 'discharged')
                            <form action="{{ route('admin.emergency.discharge', $case) }}" method="POST" onsubmit="return confirm('Discharge patient and free up the bed?');">
                                @csrf
                                <button type="submit" class="bg-emerald-500/20 text-emerald-400 hover:bg-emerald-500 hover:text-white border border-emerald-500/50 px-3 py-1.5 rounded-lg text-xs font-bold uppercase tracking-wider transition-all">Discharge</button>
                            </form>
                        @else
                            <span class="text-gray-500 text-xs font-bold uppercase tracking-wider">Discharged</span>
                        @endif
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-12 bg-gray-800/30 rounded-2xl border border-gray-700 border-dashed">
                    <svg class="w-12 h-12 text-emerald-500 mx-auto mb-3 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <p class="text-gray-400 font-medium tracking-wide">Emergency Room is clear. No active triage cases.</p>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
