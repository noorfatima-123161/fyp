@extends(Auth::check() && Auth::user()->hasRole('Admin') ? 'layouts.admin' : (Auth::check() && Auth::user()->hasRole('Doctor') ? 'layouts.doctor' : 'layouts.patient'))

@section('title', 'Doctor Schedules')
@section('header', 'Doctor Duty Schedule')

@section('content')
<div class="space-y-6">

    <!-- Add/Update Schedule Form -->
    <div class="bg-gray-900/60 backdrop-blur-xl border border-gray-700/50 rounded-2xl p-6 shadow-2xl">
        <h3 class="text-xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-cyan-400 to-blue-400 mb-4 font-orbitron">Set Doctor Availability</h3>
        
        <form action="{{ route('admin.schedules.store') }}" method="POST" class="flex flex-wrap items-end gap-4">
            @csrf
            
            <div class="flex-1 min-w-[200px]">
                <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Doctor</label>
                <select name="doctor_id" required class="w-full bg-gray-800 text-white border border-gray-700 rounded-lg px-4 py-2 focus:ring-1 focus:ring-cyan-500 outline-none">
                    <option value="">Select Doctor...</option>
                    @foreach($doctors as $doc)
                        <option value="{{ $doc->id }}">Dr. {{ $doc->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="w-40">
                <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Day of Week</label>
                <select name="day_of_week" required class="w-full bg-gray-800 text-white border border-gray-700 rounded-lg px-4 py-2 focus:ring-1 focus:ring-cyan-500 outline-none">
                    @foreach(['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'] as $day)
                        <option value="{{ $day }}">{{ $day }}</option>
                    @endforeach
                </select>
            </div>

            <div class="w-32">
                <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Start Time</label>
                <input type="time" name="start_time" value="09:00" required class="w-full bg-gray-800 text-white border border-gray-700 rounded-lg px-4 py-2 focus:ring-1 focus:ring-cyan-500 outline-none">
            </div>

            <div class="w-32">
                <label class="block text-xs font-bold text-gray-400 uppercase mb-1">End Time</label>
                <input type="time" name="end_time" value="17:00" required class="w-full bg-gray-800 text-white border border-gray-700 rounded-lg px-4 py-2 focus:ring-1 focus:ring-cyan-500 outline-none">
            </div>

            <div class="flex items-center space-x-2 pb-2">
                <input type="checkbox" name="is_available" value="1" checked id="is_available" class="w-4 h-4 text-cyan-500 bg-gray-800 border-gray-700 rounded focus:ring-cyan-500 focus:ring-2">
                <label for="is_available" class="text-sm font-bold text-gray-300">Active / Available</label>
            </div>

            <button type="submit" class="bg-gradient-to-r from-cyan-600 to-blue-600 hover:from-cyan-500 hover:to-blue-500 text-white px-6 py-2 rounded-lg font-bold shadow-lg transform transition-all hover:-translate-y-0.5">
                Save Schedule
            </button>
        </form>
    </div>

    <!-- Roster Grid -->
    <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">
        @foreach($doctors as $doctor)
        <div class="bg-gray-800/80 backdrop-blur-md border border-gray-700 rounded-xl overflow-hidden shadow-xl">
            <div class="p-4 border-b border-gray-700 bg-gray-900/40 flex justify-between items-center">
                <h4 class="font-bold text-white text-lg">Dr. {{ $doctor->name }}</h4>
                <span class="text-xs text-gray-400 bg-gray-800 px-2 py-1 rounded border border-gray-600">Weekly Roster</span>
            </div>
            
            <div class="p-4">
                <div class="space-y-2">
                    @php 
                        $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday']; 
                        $docSchedules = $doctor->schedules->keyBy('day_of_week');
                    @endphp
                    
                    @foreach($days as $day)
                        @php
                            $sched = $docSchedules->get($day);
                            $isActive = $sched && $sched->is_available;
                        @endphp
                        <div class="flex items-center justify-between p-2 rounded-lg {{ $isActive ? 'bg-emerald-500/10 border border-emerald-500/30' : 'bg-gray-900/50 border border-gray-700' }}">
                            <span class="text-sm font-bold w-24 {{ $isActive ? 'text-emerald-400' : 'text-gray-500' }}">{{ $day }}</span>
                            
                            @if($isActive)
                                <span class="text-xs text-emerald-200 font-mono">{{ \Carbon\Carbon::parse($sched->start_time)->format('h:i A') }} - {{ \Carbon\Carbon::parse($sched->end_time)->format('h:i A') }}</span>
                                <span class="text-[10px] uppercase font-bold text-emerald-400 tracking-wider bg-emerald-500/20 px-2 py-0.5 rounded border border-emerald-500/30">Active</span>
                            @else
                                <span class="text-xs text-gray-600 font-mono">--:--</span>
                                <span class="text-[10px] uppercase font-bold text-red-400 tracking-wider bg-red-500/10 px-2 py-0.5 rounded border border-red-500/30">Inactive</span>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endforeach
    </div>

</div>
@endsection
