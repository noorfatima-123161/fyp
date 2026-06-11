@extends(Auth::check() && Auth::user()->hasRole('Admin') ? 'layouts.admin' : (Auth::check() && Auth::user()->hasRole('Doctor') ? 'layouts.doctor' : 'layouts.patient'))
@section('title', 'View Appointment')
@section('header', 'Appointment Details')

@section('content')
<div class="section-card p-6">
    <h3 class="text-lg font-bold text-slate-800 mb-4">Appointment #{{ $appointment->id }}</h3>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
        <div>
            <p class="font-semibold text-slate-600">Patient:</p>
            <p class="text-slate-800">{{ $appointment->patient->user->name ?? 'N/A' }}</p>
        </div>
        <div>
            <p class="font-semibold text-slate-600">Doctor:</p>
            <p class="text-slate-800">Dr. {{ $appointment->doctor->name ?? 'N/A' }}</p>
        </div>
        <div>
            <p class="font-semibold text-slate-600">Date & Time:</p>
            <p class="text-slate-800">{{ \Carbon\Carbon::parse($appointment->appointment_date)->format('d M Y') }} at {{ $appointment->appointment_time ? \Carbon\Carbon::parse($appointment->appointment_time)->format('h:i A') : '—' }}</p>
        </div>
        <div>
            <p class="font-semibold text-slate-600">Status:</p>
            <p class="text-slate-800">{{ ucfirst($appointment->status) }}</p>
        </div>
        @if($appointment->reason)
        <div class="col-span-1 md:col-span-2">
            <p class="font-semibold text-slate-600">Reason/Symptoms:</p>
            <p class="text-slate-800">{{ $appointment->reason }}</p>
        </div>
        @endif
    </div>
    <div class="mt-6 flex space-x-3">
        <a href="{{ route('admin.appointments.index') }}" class="bg-slate-200 hover:bg-slate-300 text-slate-700 px-4 py-2 rounded-lg text-xs font-semibold transition-colors">Back to Appointments</a>
    </div>
</div>
@endsection
