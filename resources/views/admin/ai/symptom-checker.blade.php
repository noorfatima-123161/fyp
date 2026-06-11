@extends(Auth::check() && Auth::user()->hasRole('Admin') ? 'layouts.admin' : (Auth::check() && Auth::user()->hasRole('Doctor') ? 'layouts.doctor' : 'layouts.patient'))

@section('title', 'AI Symptom Router')

@section('header', 'Intelligent Triage System')

@section('content')
<div class="max-w-3xl mx-auto">
    
    <!-- INTRO -->
    <div class="text-center mb-8">
        <h2 class="text-2xl font-bold text-gray-800">Describe your symptoms</h2>
        <p class="text-gray-500">Our AI engine will analyze your condition and suggest the right department.</p>
    </div>

    <!-- INPUT AREA -->
    <div class="bg-white rounded-lg shadow-lg p-6 mb-6">
        <form id="aiForm" onsubmit="event.preventDefault(); diagnose();">
            <div class="relative">
                <input type="text" id="symptomInput" 
                       placeholder="e.g. I have severe chest pain and I am sweating..." 
                       class="w-full pl-4 pr-12 py-4 border-2 border-blue-100 rounded-xl focus:outline-none focus:border-blue-500 text-lg transition-colors"
                       autocomplete="off">
                <button type="submit" class="absolute right-2 top-2 bg-blue-600 text-white p-2 rounded-lg hover:bg-blue-700 transition">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                </button>
            </div>
        </form>
    </div>

    <!-- RESULTS AREA (Hidden by default) -->
    <div id="resultsArea" class="hidden space-y-4">
        
        <!-- ALERT CARD -->
        <div id="alertCard" class="rounded-lg p-6 flex items-start">
            <!-- JS will inject content here -->
        </div>

        <!-- MATCHES LIST -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="font-bold text-gray-700 mb-4">Possible Conditions</h3>
            <div id="conditionsList" class="space-y-4">
                <!-- JS will inject list here -->
            </div>
        </div>
    </div>

</div>

<!-- JAVASCRIPT LOGIC -->
<script>
    async function diagnose() {
        const input = document.getElementById('symptomInput').value;
        const resultsArea = document.getElementById('resultsArea');
        const alertCard = document.getElementById('alertCard');
        const list = document.getElementById('conditionsList');

        if (!input) return;

        // Show loading
        alertCard.innerHTML = '<div class="text-blue-600 font-bold animate-pulse">Analyzing symptoms...</div>';
        alertCard.className = 'rounded-lg p-6 flex items-start bg-blue-50 border border-blue-200';
        resultsArea.classList.remove('hidden');

        try {
            const response = await fetch('{{ route("admin.ai.diagnose") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ symptoms: input })
            });

            const data = await response.json();

            // 1. Handle Alert / Priority
            if (data.severity === 'critical') {
                alertCard.className = 'rounded-lg p-6 flex items-start bg-red-100 border-l-4 border-red-600 animate-pulse';
                alertCard.innerHTML = `
                    <svg class="w-8 h-8 text-red-600 mr-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                    <div>
                        <h3 class="text-lg font-bold text-red-800">POTENTIAL EMERGENCY DETECTED</h3>
                        <p class="text-red-700">Based on your symptoms, this may be critical. Please seek immediate medical attention.</p>
                    </div>
                `;
            } else if (data.severity === 'high') {
                alertCard.className = 'rounded-lg p-6 flex items-start bg-orange-100 border-l-4 border-orange-500';
                alertCard.innerHTML = `
                    <svg class="w-8 h-8 text-orange-600 mr-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <div>
                        <h3 class="text-lg font-bold text-orange-800">Urgent Attention Required</h3>
                        <p class="text-orange-700">Your symptoms suggest a condition that needs a doctor's visit soon.</p>
                    </div>
                `;
            } else {
                alertCard.className = 'rounded-lg p-6 flex items-start bg-green-100 border-l-4 border-green-500';
                alertCard.innerHTML = `
                    <svg class="w-8 h-8 text-green-600 mr-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <div>
                        <h3 class="text-lg font-bold text-green-800">Analysis Complete</h3>
                        <p class="text-green-700">We have some suggestions based on your description.</p>
                    </div>
                `;
            }

            // 2. List Conditions
            list.innerHTML = '';
            if (data.recommendations && data.recommendations.length > 0) {
                data.recommendations.forEach(rec => {
                    const matchPercent = rec.score + '% Match';
                    let badgeColor = rec.score > 75 ? 'bg-red-100 text-red-800' : (rec.score > 50 ? 'bg-yellow-100 text-yellow-800' : 'bg-gray-100 text-gray-800');

                    const html = `
                        <div class="border rounded-lg p-4 hover:shadow-md transition">
                            <div class="flex justify-between items-start">
                                <h4 class="font-bold text-gray-900">${rec.disease.name}</h4>
                                <span class="text-xs font-bold px-2 py-1 rounded ${badgeColor}">${matchPercent}</span>
                            </div>
                            <p class="text-sm text-gray-600 mt-1">${rec.disease.description || 'No description available.'}</p>
                            <div class="mt-3 p-3 bg-gray-50 rounded text-sm text-gray-700">
                                <strong>Recommendation:</strong> ${rec.disease.recommended_action}
                            </div>
                        </div>
                    `;
                    list.innerHTML += html;
                });
            } else {
                list.innerHTML = '<p class="text-gray-500">No specific conditions found matching your description exactly.</p>';
            }

        } catch (error) {
            console.error(error);
            alertCard.innerHTML = '<p class="text-red-500">Error processing request. Please try again.</p>';
        }
    }
</script>
@endsection
