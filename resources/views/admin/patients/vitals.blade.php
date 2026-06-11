@extends(Auth::check() && Auth::user()->hasRole('Admin') ? 'layouts.admin' : (Auth::check() && Auth::user()->hasRole('Doctor') ? 'layouts.doctor' : 'layouts.patient'))

@section('title', "Vitals: {$patient->user->name}")

@section('header', "Patient Vitals: {$patient->user->name}")

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    
    <!-- LEFT COLUMN: Input Form -->
    <div class="lg:col-span-1">
        <div class="bg-white rounded-lg shadow p-6 sticky top-6">
            <h3 class="text-lg font-bold text-gray-800 mb-4">Record New Vitals</h3>
            
            <form action="{{ route('admin.patients.vitals.store', $patient) }}" method="POST">
                @csrf

                <div class="space-y-4">
                    <!-- BP -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Blood Pressure (mmHg)</label>
                        <div class="grid grid-cols-2 gap-2 mt-1">
                            <input type="number" name="bp_systolic" placeholder="Systolic (120)" required class="border-gray-300 rounded shadow-sm">
                            <input type="number" name="bp_diastolic" placeholder="Diastolic (80)" required class="border-gray-300 rounded shadow-sm">
                        </div>
                    </div>

                    <!-- Heart Rate & Oxygen -->
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Heart Rate (BPM)</label>
                            <input type="number" name="heart_rate" placeholder="72" required class="mt-1 block w-full border-gray-300 rounded shadow-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">SpO2 (%)</label>
                            <input type="number" name="oxygen_saturation" placeholder="98" required class="mt-1 block w-full border-gray-300 rounded shadow-sm">
                        </div>
                    </div>

                    <!-- Temp & Sugar -->
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Temp (°C)</label>
                            <input type="number" step="0.1" name="temperature" placeholder="36.6" required class="mt-1 block w-full border-gray-300 rounded shadow-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Sugar (mg/dL)</label>
                            <input type="number" name="blood_sugar" placeholder="90" required class="mt-1 block w-full border-gray-300 rounded shadow-sm">
                        </div>
                    </div>

                    <button type="submit" class="w-full bg-blue-600 text-white py-2 px-4 rounded-md hover:bg-blue-700 transition">
                        Analyze & Save
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- RIGHT COLUMN: Visualization & History -->
    <div class="lg:col-span-2 space-y-6">
        
        <!-- CHART.JS CANVAS -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-bold text-gray-800 mb-4">Vitals History (Last 20)</h3>
            <div class="relative h-64 w-full">
                <canvas id="vitalsChart"></canvas>
            </div>
        </div>

        <!-- HISTORY TABLE -->
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Time</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">BP</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">HR / SpO2</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Risk Score</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($vitalsHistory as $vital)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ $vital->created_at->format('H:i') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                {{ $vital->bp_systolic }} / {{ $vital->bp_diastolic }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                <span class="block">{{ $vital->heart_rate }} bpm</span>
                                <span class="text-xs {{ $vital->oxygen_saturation < 95 ? 'text-red-500 font-bold' : '' }}">
                                    {{ $vital->oxygen_saturation }} % SpO2
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ $vital->risk_score }} / 10
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($vital->status == 'critical')
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                        Critical
                                    </span>
                                @elseif($vital->status == 'warning')
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                        Warning
                                    </span>
                                @else
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                        Stable
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="p-4 text-center text-gray-500">No vitals recorded yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- SCRIPTS FOR CHART.JS -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('vitalsChart').getContext('2d');
    
    // Prepare Data from PHP
    const labels = {{ $vitalsHistory->pluck('created_at')->map(fn($d) => $d->format('H:i')) }};
    const bpData = {{ $vitalsHistory->pluck('bp_systolic') }};
    const hrData = {{ $vitalsHistory->pluck('heart_rate') }};

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [
                {
                    label: 'Systolic BP',
                    data: bpData,
                    borderColor: 'rgb(59, 130, 246)', // Blue
                    tension: 0.1
                },
                {
                    label: 'Heart Rate',
                    data: hrData,
                    borderColor: 'rgb(239, 68, 68)', // Red
                    tension: 0.1
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: { beginAtZero: false }
            }
        }
    });
</script>
@endsection
