@extends(Auth::check() && Auth::user()->hasRole('Admin') ? 'layouts.admin' : (Auth::check() && Auth::user()->hasRole('Doctor') ? 'layouts.doctor' : 'layouts.patient'))
@section('header', 'Create Prescription')

@php
    $role = 'admin';
    if (Auth::user()->hasRole('Doctor')) {
        $role = 'doctor';
    } elseif (Auth::user()->hasRole('Patient')) {
        $role = 'patient';
    }
@endphp

@section('content')
<div class="max-w-4xl mx-auto bg-white p-6 rounded shadow">
    <form action="{{ route($role . '.pharmacy.store-prescription') }}" method="POST">
        @csrf
        <div class="grid grid-cols-2 gap-6 mb-6">
            <div>
                <label class="block text-sm font-bold mb-1">Patient</label>
                <select name="patient_id" class="w-full border rounded p-2">
                    @foreach($patients as $p)
                        <option value="{{ $p->id }}">{{ $p->user->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-bold mb-1">Doctor</label>
                <select name="doctor_id" class="w-full border rounded p-2">
                    @foreach($doctors as $d)
                        <option value="{{ $d->id }}">Dr. {{ $d->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <h3 class="font-bold mb-4">Medicines</h3>
        <div class="space-y-4">
            @foreach($medicines as $med)
                <div class="flex items-center gap-4 p-3 border rounded bg-gray-50">
                    <input type="checkbox" name="medicines[{{ $med->id }}][selected]" class="h-5 w-5">
                    <div class="flex-1">
                        <span class="font-bold block">{{ $med->name }}</span>
                        <span class="text-xs text-gray-500">Stock: {{ $med->stock }}</span>
                    </div>
                    <input type="text" name="medicines[{{ $med->id }}][dosage]" placeholder="Dosage (e.g. 1-1-1)" class="border rounded p-1 w-32">
                    <input type="number" name="medicines[{{ $med->id }}][quantity]" placeholder="Qty" class="border rounded p-1 w-20">
                </div>
            @endforeach
        </div>

        <button type="submit" class="mt-6 bg-blue-600 text-white px-6 py-2 rounded w-full">Issue Prescription</button>
    </form>
</div>
@endsection
