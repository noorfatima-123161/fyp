@extends(Auth::check() && Auth::user()->hasRole('Admin') ? 'layouts.admin' : (Auth::check() && Auth::user()->hasRole('Doctor') ? 'layouts.doctor' : 'layouts.patient'))

@section('title', 'Appointments & Queue')

@section('header', 'Appointment Management')

@php
    $role = 'admin';
    if (Auth::user()->hasRole('Doctor')) {
        $role = 'doctor';
    } elseif (Auth::user()->hasRole('Patient')) {
        $role = 'patient';
    }
@endphp

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    
    <!-- LEFT COLUMN: Booking Form -->
    <div class="lg:col-span-1 space-y-6">
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2">New Appointment</h3>
            
            <form action="{{ route($role . '.appointments.store') }}" method="POST">
                @csrf
                
                <!-- Select Patient -->
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Patient</label>
                    <select name="patient_id" required class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Select Patient...</option>
                        @foreach($patients as $patient)
                            <option value="{{ $patient->id }}">{{ $patient->user->name }} ({{ $patient->cnic }})</option>
                        @endforeach
                    </select>
                </div>

                <!-- Select Doctor -->
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Doctor</label>
                    <select name="doctor_id" required class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Select Doctor...</option>
                        @foreach($doctors as $doctor)
                            <option value="{{ $doctor->id }}">Dr. {{ $doctor->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Date & Time Grid -->
                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Date</label>
                        <input type="date" id="appointment_date" name="appointment_date" required class="w-full border-gray-300 rounded-md shadow-sm" onchange="filterDoctors()">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Time</label>
                        <input type="time" name="appointment_time" required class="w-full border-gray-300 rounded-md shadow-sm">
                    </div>
                </div>

                <!-- Reason -->
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Reason / Symptoms</label>
                    <textarea name="reason" rows="2" class="w-full border-gray-300 rounded-md shadow-sm"></textarea>
                </div>

                <button type="submit" class="w-full bg-blue-600 text-white py-2 px-4 rounded-md hover:bg-blue-700 transition">
                    Book Appointment
                </button>
            </form>
            
            <script>
                const doctorsData = @json($doctors);
                
                function filterDoctors() {
                    const dateStr = document.getElementById('appointment_date').value;
                    const docSelect = document.querySelector('select[name="doctor_id"]');
                    
                    if (!dateStr) return;
                    
                    const date = new Date(dateStr);
                    const days = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
                    const dayOfWeek = days[date.getDay()];
                    
                    Array.from(docSelect.options).forEach(opt => {
                        if (opt.value === "") return;
                        
                        const docId = parseInt(opt.value);
                        const doc = doctorsData.find(d => d.id === docId);
                        
                        if (doc) {
                            const schedule = doc.schedules.find(s => s.day_of_week === dayOfWeek);
                            if (schedule && schedule.is_available) {
                                opt.disabled = false;
                                opt.text = `Dr. ${doc.name}`;
                            } else {
                                opt.disabled = true;
                                opt.text = `Dr. ${doc.name} (Inactive - ${dayOfWeek})`;
                            }
                        }
                    });
                    
                    if (docSelect.selectedOptions[0]?.disabled) {
                        docSelect.value = "";
                    }
                }
            </script>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-2 gap-4">
            <div class="bg-blue-50 p-4 rounded-lg border border-blue-100 text-center">
                <span class="block text-2xl font-bold text-blue-600">{{ $appointments->total() }}</span>
                <span class="text-xs text-gray-500 uppercase tracking-wide">Total</span>
            </div>
            <div class="bg-yellow-50 p-4 rounded-lg border border-yellow-100 text-center">
                <span class="block text-2xl font-bold text-yellow-600">
                    {{ $appointments->where('status', 'scheduled')->count() }}
                </span>
                <span class="text-xs text-gray-500 uppercase tracking-wide">Pending</span>
            </div>
        </div>
    </div>

    <!-- RIGHT COLUMN: Queue List -->
    <div class="lg:col-span-2">
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="p-4 border-b flex justify-between items-center bg-gray-50">
                <h3 class="font-bold text-gray-800">Today's Queue</h3>
                
                <!-- Filters -->
                <div class="flex space-x-2">
                    <input type="date" name="filter_date" value="{{ request('date') ?? today()->format('Y-m-d') }}" 
                           onchange="window.location.href='?date='+this.value"
                           class="text-sm border-gray-300 rounded shadow-sm">
                    <select onchange="window.location.href='?status='+this.value" class="text-sm border-gray-300 rounded shadow-sm">
                        <option value="">All Status</option>
                        <option value="scheduled" {{ request('status') == 'scheduled' ? 'selected' : '' }}>Scheduled</option>
                        <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                        <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Queue</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Time</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Patient</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Doctor</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Action</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($appointments as $appt)
                            <tr class="hover:bg-gray-50">
                                <!-- Queue Number Badge -->
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center justify-center h-8 w-8 rounded-full bg-blue-100 text-blue-800 font-bold text-sm">
                                        {{ $appt->queue_number }}
                                    </span>
                                </td>
                                
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ $appt->appointment_time }}
                                </td>

                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-gray-900">{{ $appt->patient->user->name }}</div>
                                    <div class="text-xs text-gray-500">{{ $appt->reason }}</div>
                                </td>

                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    Dr. {{ $appt->doctor->name }}
                                </td>

                                <!-- Status Pills -->
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($appt->status == 'scheduled')
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">Scheduled</span>
                                    @elseif($appt->status == 'completed')
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Completed</span>
                                    @elseif($appt->status == 'cancelled')
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">Cancelled</span>
                                    @endif
                                </td>

                                <!-- Actions -->
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <form action="{{ route($role . '.appointments.status', $appt) }}" method="POST" class="inline">
                                        @csrf
                                        @if($appt->status == 'scheduled')
                                            <button type="submit" name="status" value="completed" class="text-green-600 hover:text-green-900 mr-2" title="Mark Complete">✓</button>
                                            <button type="submit" name="status" value="cancelled" class="text-red-600 hover:text-red-900 mr-2" title="Cancel">✕</button>
                                        @endif
                                    </form>

                                    @if($appt->status == 'scheduled')
                                    <form action="{{ route('telemedicine.generate') }}" method="POST" class="inline">
                                        @csrf
                                        <input type="hidden" name="appointment_id" value="{{ $appt->id }}">
                                        <button type="submit" class="text-blue-600 hover:text-blue-900 font-bold" title="Start Telemedicine Call">📹 Video</button>
                                    </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-10 text-center text-gray-500">No appointments found for this date.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <div class="p-4 border-t">
                {{ $appointments->appends(request()->query())->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
