


@extends(Auth::check() && Auth::user()->hasRole('Admin') ? 'layouts.admin' : (Auth::check() && Auth::user()->hasRole('Doctor') ? 'layouts.doctor' : 'layouts.patient'))

@section('title', 'Enter Lab Results')

@section('header', 'Process Lab Test')

@section('content')
<div class="max-w-2xl mx-auto bg-white rounded-lg shadow p-6">
    <h3 class="text-xl font-bold mb-4">Results for: {{ $report->test_name }}</h3>
    <p class="text-sm text-gray-500 mb-6">Patient: {{ $report->patient->user->name }}</p>

    <form action="{{ route('admin.lab.update', $report) }}" method="POST">
        @method('PUT')
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Hemoglobin -->
            <div>
                <label class="block text-sm font-medium text-gray-700">Hemoglobin (g/dL)</label>
                <input type="number" step="0.1" name="hemoglobin" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                <p class="text-xs text-gray-400 mt-1">Normal: 12.0 - 16.0</p>
            </div>

            <!-- WBC -->
            <div>
                <label class="block text-sm font-medium text-gray-700">WBC Count (x10^9/L)</label>
                <input type="number" step="0.1" name="wbc" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                <p class="text-xs text-gray-400 mt-1">Normal: 4.5 - 11.0</p>
            </div>

            <!-- Platelets -->
            <div>
                <label class="block text-sm font-medium text-gray-700">Platelets (x10^9/L)</label>
                <input type="number" step="1" name="platelets" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                <p class="text-xs text-gray-400 mt-1">Normal: 150 - 450</p>
            </div>
        </div>

        <div class="mt-6">
            <label class="block text-sm font-medium text-gray-700">Technician Notes</label>
            <textarea name="notes" rows="3" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm"></textarea>
        </div>

        <div class="mt-8">
            <button type="submit" class="w-full bg-green-600 text-white py-2 px-4 rounded hover:bg-green-700">
                Save & Analyze
            </button>
        </div>
    </form>
</div>
@endsection
