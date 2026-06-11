@extends(auth()->user()->hasRole('Admin') ? 'layouts.admin' : (auth()->user()->hasRole('Doctor') ? 'layouts.doctor' : 'layouts.patient'))

@section('title', 'Video Consultation')
@section('header', 'Telemedicine Room')

@section('content')
<div class="flex h-[calc(100vh-12rem)] gap-6">
    
    <!-- Main Video Area -->
    <div class="w-3/4 bg-black rounded-2xl overflow-hidden shadow-2xl border border-gray-700 relative">
        <div id="meet" class="w-full h-full"></div>
        
        <!-- Loading Overlay -->
        <div id="loading" class="absolute inset-0 flex flex-col items-center justify-center bg-gray-900 z-10">
            <div class="w-16 h-16 border-4 border-cyan-500 border-t-transparent rounded-full animate-spin mb-4"></div>
            <p class="text-cyan-400 font-bold text-xl animate-pulse">Initializing Secure Connection...</p>
        </div>
    </div>

    <!-- Sidebar Info Area -->
    <div class="w-1/4 bg-gray-900/60 backdrop-blur-xl border border-gray-700/50 rounded-2xl p-6 shadow-2xl flex flex-col">
        <h3 class="text-xl font-bold text-white mb-6 border-b border-gray-700 pb-2">Session Details</h3>
        
        <div class="space-y-4 flex-1">
            <div class="bg-gray-800/50 p-4 rounded-xl border border-gray-700/50">
                <p class="text-gray-400 text-sm">Doctor</p>
                <p class="text-white font-semibold text-lg">{{ $appointment->doctor->name }}</p>
            </div>
            
            <div class="bg-gray-800/50 p-4 rounded-xl border border-gray-700/50">
                <p class="text-gray-400 text-sm">Patient</p>
                <p class="text-white font-semibold text-lg">{{ $appointment->patient->user->name }}</p>
            </div>
            
            <div class="bg-gray-800/50 p-4 rounded-xl border border-gray-700/50">
                <p class="text-gray-400 text-sm">Appointment Date</p>
                <p class="text-cyan-400 font-semibold">{{ \Carbon\Carbon::parse($appointment->appointment_date)->format('M d, Y - h:i A') }}</p>
            </div>
            
            <div class="bg-gray-800/50 p-4 rounded-xl border border-gray-700/50">
                <p class="text-gray-400 text-sm">Status</p>
                <p class="text-green-400 font-bold flex items-center mt-1">
                    <span class="w-2 h-2 rounded-full bg-green-500 mr-2 animate-pulse"></span>
                    Live Connection
                </p>
            </div>
        </div>
        
        <div class="mt-4 pt-4 border-t border-gray-700 flex justify-center">
            <a href="{{ url()->previous() }}" class="bg-red-600 hover:bg-red-700 text-white font-bold py-3 px-6 rounded-xl shadow-lg transition-colors flex items-center justify-center w-full">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 8l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2M5 3a2 2 0 00-2 2v1c0 8.284 6.716 15 15 15h1a2 2 0 002-2v-3.28a1 1 0 00-.684-.948l-4.493-1.498a1 1 0 00-1.21.502l-1.13 2.257a11.042 11.042 0 01-5.516-5.517l2.257-1.128a1 1 0 00.502-1.21L9.228 3.683A1 1 0 008.279 3H5z"></path></svg>
                Leave Session
            </a>
        </div>
    </div>
</div>

<!-- Jitsi Meet API -->
<script src='https://meet.jit.si/external_api.js'></script>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const domain = 'meet.jit.si';
        const options = {
            roomName: '{{ $session->meeting_link }}',
            width: '100%',
            height: '100%',
            parentNode: document.querySelector('#meet'),
            userInfo: {
                displayName: '{{ auth()->user()->name }}'
            },
            configOverwrite: {
                disableDeepLinking: true,
                prejoinPageEnabled: false,
            },
            interfaceConfigOverwrite: {
                SHOW_CHROME_EXTENSION_BANNER: false,
                TOOLBAR_BUTTONS: [
                    'microphone', 'camera', 'desktop', 'fullscreen',
                    'fodeviceselection', 'profile', 'chat', 'settings', 'videoquality',
                    'filmstrip', 'shortcuts', 'tileview'
                ],
            }
        };
        
        setTimeout(() => {
            const api = new JitsiMeetExternalAPI(domain, options);
            document.getElementById('loading').style.display = 'none';
        }, 1500); // Small delay to show the awesome loading animation
    });
</script>
@endsection
