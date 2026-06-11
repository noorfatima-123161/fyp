@extends(auth()->user()->hasRole('Doctor') ? 'layouts.doctor' : 'layouts.patient')

@section('title', 'AI Symptom Checker')
@section('header', 'AI Medical Assistant')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    
    <div class="bg-gray-900/60 backdrop-blur-xl border border-gray-700/50 rounded-2xl p-8 shadow-2xl relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-br from-cyan-500/10 to-purple-500/10 z-0"></div>
        <div class="relative z-10">
            <h2 class="text-3xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-cyan-400 to-purple-400 mb-4 tracking-tight">Describe Your Symptoms</h2>
            <p class="text-gray-300 text-lg mb-6">Our advanced AI model will analyze your symptoms and provide a preliminary assessment.</p>

            @if(session('success'))
                <div class="bg-green-500/20 border-l-4 border-green-500 text-green-300 p-4 rounded mb-6 backdrop-blur-md">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-500/20 border-l-4 border-red-500 text-red-300 p-4 rounded mb-6 backdrop-blur-md">
                    {{ session('error') }}
                </div>
            @endif

            <form action="{{ route('patient.ai.diagnose') }}" method="POST">
                @csrf
                <div class="relative">
                    <textarea name="symptoms" rows="4" class="w-full bg-gray-800/80 border border-gray-600 rounded-xl p-4 text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:border-transparent transition-all shadow-inner resize-none" placeholder="E.g., I have been experiencing a severe headache and slight fever for the past two days..."></textarea>
                </div>
                <div class="mt-4 flex justify-end">
                    <button type="submit" class="bg-gradient-to-r from-cyan-500 to-blue-600 hover:from-cyan-400 hover:to-blue-500 text-white font-bold py-3 px-8 rounded-full shadow-lg shadow-cyan-500/30 transform hover:-translate-y-1 transition-all flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                        Analyze Symptoms
                    </button>
                </div>
            </form>
        </div>
    </div>

    @if(session('latest_result'))
        @php 
            $latest = session('latest_result'); 
            $aiData = json_decode($latest->ai_result);
            
            $borderColor = 'border-gray-500';
            $bgColor = 'bg-gray-800/50';
            $iconColor = 'text-gray-400';
            
            if($aiData->urgency == 'High') {
                $borderColor = 'border-red-500';
                $bgColor = 'bg-red-900/30';
                $iconColor = 'text-red-400';
            } elseif($aiData->urgency == 'Moderate') {
                $borderColor = 'border-orange-500';
                $bgColor = 'bg-orange-900/30';
                $iconColor = 'text-orange-400';
            } else {
                $borderColor = 'border-cyan-500';
                $bgColor = 'bg-cyan-900/30';
                $iconColor = 'text-cyan-400';
            }
        @endphp
        
        <div class="{{ $bgColor }} backdrop-blur-xl border-l-4 {{ $borderColor }} rounded-xl p-6 shadow-xl animate-fade-in-up">
            <div class="flex items-start">
                <div class="{{ $iconColor }} mr-4 mt-1">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <div>
                    <h3 class="text-xl font-bold text-white mb-2">Analysis Result (Urgency: {{ $aiData->urgency }})</h3>
                    <p class="text-gray-200 text-lg leading-relaxed">{{ $aiData->diagnosis }}</p>
                    <p class="text-gray-400 text-sm mt-4 italic border-t border-gray-700/50 pt-2">{{ $aiData->disclaimer }}</p>
                </div>
            </div>
        </div>
    @endif

</div>

<style>
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .animate-fade-in-up { animation: fadeInUp 0.6s ease-out forwards; }
</style>
@endsection
