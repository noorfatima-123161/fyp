<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Medical Services | HMS</title>

    <!-- Meta Tags for SEO -->
    <meta name="description" content="Explore clinical medical services, patient diagnostics vaults, smart severity triage and pharmacy hubs on HMS.">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                    colors: {
                        primary: '#2b333e',
                    }
                }
            }
        }
    </script>

    <style>
        body {
            background-color: #f8fafc;
            color: #1e293b;
        }

        .card-panel {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
        }

        .image-zoom-container {
            overflow: hidden;
            border-radius: 1.25rem;
        }
        .image-zoom-container img {
            transition: transform 0.6s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .image-zoom-container:hover img {
            transform: scale(1.05);
        }
    </style>
</head>
<body class="antialiased min-h-screen relative flex flex-col justify-between">

    <!-- HEADER / NAVIGATION -->
    <nav class="bg-white border-b border-gray-100 z-50">
        <div class="max-w-[1400px] mx-auto px-6 h-20 flex items-center justify-between">
            <!-- Logo -->
            <a href="/" class="flex items-center space-x-3">
                <svg class="w-8 h-8 text-primary" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zM9 17H7v-2h2v2zm0-4H7v-2h2v2zm0-4H7V7h2v2zm4 8h-2v-2h2v2zm0-4h-2v-2h2v2zm0-4h-2V7h2v2zm4 8h-2v-2h2v2zm0-4h-2v-2h2v2zm0-4h-2V7h2v2z"/>
                </svg>
                <div class="leading-tight">
                    <span class="block text-xl font-bold text-gray-900 tracking-tight">HMS</span>
                    <span class="block text-[10px] text-gray-500 uppercase tracking-widest font-medium">Hospital Management System</span>
                </div>
            </a>

            <!-- Nav Links -->
            <div class="hidden md:flex items-center space-x-8 text-sm font-semibold text-gray-600">
                <a href="/" class="hover:text-gray-900 pb-1">Home</a>
                <a href="{{ route('services') }}" class="text-gray-900 border-b-2 border-gray-900 pb-1">Medical Services</a>
                <a href="{{ route('metrics') }}" class="hover:text-gray-900 pb-1">Core Metrics</a>
                <a href="{{ route('contact') }}" class="hover:text-gray-900 pb-1">Contact & Support</a>
            </div>

            <!-- Access Gateways -->
            <div class="flex items-center space-x-4">
                @auth
                    <a href="{{ url('/dashboard') }}" class="px-5 py-2.5 text-sm font-semibold text-white bg-primary rounded-lg hover:bg-gray-800 transition shadow-sm">
                        Dashboard Portal
                    </a>
                @else
                    <a href="{{ route('login') }}" class="px-5 py-2.5 text-sm font-semibold text-white bg-primary rounded-lg hover:bg-gray-800 transition shadow-sm">
                        Login
                    </a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="px-5 py-2.5 text-sm font-semibold text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition shadow-sm">
                            Sign Up
                        </a>
                    @endif
                @endauth
            </div>
        </div>
    </nav>

    <!-- MAIN SERVICES SHOWCASE -->
    <main class="max-w-[1400px] mx-auto px-6 py-12 md:py-20 flex-1 z-10 relative w-full">
        <div class="text-center max-w-3xl mx-auto mb-16 space-y-4">
            <div class="inline-flex items-center space-x-2 px-3 py-1 rounded-full bg-gray-100 border border-gray-200">
                <span class="h-1.5 w-1.5 rounded-full bg-primary"></span>
                <span class="text-[10px] font-bold text-gray-700 tracking-wider uppercase">Active Care Ecosystem</span>
            </div>
            <h1 class="text-3xl md:text-5xl font-bold text-gray-900 leading-tight">Integrated Medical Modules</h1>
            <p class="text-sm text-gray-500 leading-relaxed">
                HMS offers streamlined medical modules tailored specifically for clinics. Below are the key digital panels supporting doctors, lab scientists, and patient services.
            </p>
        </div>

        <!-- Services Grid -->
        <div class="grid md:grid-cols-2 gap-8">
            <!-- 1. Practitioner Appointment Registry -->
            <div class="card-panel p-6 rounded-3xl flex flex-col justify-between transition transform duration-200 hover:scale-105 hover:bg-white hover:shadow-lg">
                <div>
                    <!-- Visual card header image -->
                    <div class="image-zoom-container aspect-[2.1/1] w-full mb-6 relative transition transform duration-200 hover:scale-105">
                        <img src="/images/appointment_card.png" alt="Clinical Consultations and Queue Systems" class="w-full h-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-transparent to-transparent"></div>
                    </div>
                    <div class="flex items-center space-x-3 mb-4">
                        <span class="p-2 rounded-xl bg-gray-100 border border-gray-200 text-gray-700">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                        </span>
                        <h2 class="text-xl font-bold text-gray-900">Practitioner Appointment Registry</h2>
                    </div>
                    <p class="text-xs text-gray-500 leading-relaxed">
                        Say goodbye to old-school waiting list congestion. Patients can directly search for certified healthcare practitioners, select preferred consultation time blocks, and register active clinic queues in real-time. Clinicians have their own dedicated Pad to manage patients sequentially.
                    </p>
                </div>
                <div class="mt-6 pt-4 border-t border-gray-100 flex items-center justify-between">
                    <span class="text-[10px] text-gray-400 font-mono font-semibold uppercase tracking-wider">Features: Live Queue Sync</span>
                    <a href="{{ route('register') }}" class="text-xs font-semibold text-primary hover:underline flex items-center group">
                        <span>Book Consult</span>
                        <svg class="h-3.5 w-3.5 ml-1 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"></path></svg>
                    </a>
                </div>
            </div>

            <!-- 2. Digital Diagnostics Vault -->
            <div class="card-panel p-6 rounded-3xl flex flex-col justify-between transition transform duration-200 hover:scale-105 hover:bg-white hover:shadow-lg">
                <div>
                    <!-- Visual card header image -->
                    <div class="image-zoom-container aspect-[2.1/1] w-full mb-6 relative transition transform duration-200 hover:scale-105">
                        <img src="/images/lab_card.png" alt="Clinical Laboratory Diagnostics" class="w-full h-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-transparent to-transparent"></div>
                    </div>
                    <div class="flex items-center space-x-3 mb-4">
                        <span class="p-2 rounded-xl bg-gray-100 border border-gray-200 text-gray-700">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path>
                            </svg>
                        </span>
                        <h2 class="text-xl font-bold text-gray-900">Digital Diagnostics Vault</h2>
                    </div>
                    <p class="text-xs text-gray-500 leading-relaxed">
                        Access laboratory diagnostic analysis logs securely once approved by the attending lab scientists. Features live trend detection charts (Hemoglobin, WBC counts, Platelets) and instant medical PDF printouts to track clinical biomarkers historically with zero manual friction.
                    </p>
                </div>
                <div class="mt-6 pt-4 border-t border-gray-100 flex items-center justify-between">
                    <span class="text-[10px] text-gray-400 font-mono font-semibold uppercase tracking-wider">Features: biomarker tracking & PDF</span>
                    <a href="{{ route('login') }}" class="text-xs font-semibold text-primary hover:underline flex items-center group">
                        <span>Check Reports</span>
                        <svg class="h-3.5 w-3.5 ml-1 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"></path></svg>
                    </a>
                </div>
            </div>

            <!-- 3. Intelligent AI Symptom Router -->
            <div class="card-panel p-6 rounded-3xl flex flex-col justify-between transition transform duration-200 hover:scale-105 hover:bg-white hover:shadow-lg">
                <div>
                    <!-- Visual card image for AI diagnostics -->
                    <div class="image-zoom-container aspect-[2.1/1] w-full mb-6 relative transition transform duration-200 hover:scale-105">
                        <img src="/images/hms_hero_bg.png" alt="Symptom analysis and AI routing" class="w-full h-full object-cover rounded-2xl border border-gray-100">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/30 via-transparent to-transparent rounded-2xl"></div>
                    </div>
                    <div class="flex items-center space-x-3 mb-4">
                        <span class="p-2 rounded-xl bg-gray-100 border border-gray-200 text-gray-700">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                            </svg>
                        </span>
                        <h2 class="text-xl font-bold text-gray-900">Intelligent AI Symptom Router</h2>
                    </div>
                    <p class="text-xs text-gray-500 leading-relaxed">
                        Input acute physical symptoms to run immediate medical severity checks. The neural classifier maps symptoms onto recognized urgency thresholds, provides high-level medical context, and instantly routes you to the correct department queue (Emergency, Pharmacy, or Clinical Consult).
                    </p>
                </div>
                <div class="mt-6 pt-4 border-t border-gray-100 flex items-center justify-between">
                    <span class="text-[10px] text-gray-400 font-mono font-semibold uppercase tracking-wider">Features: priority risk triage</span>
                    <a href="{{ route('login') }}" class="text-xs font-semibold text-primary hover:underline flex items-center group">
                        <span>Check Severity</span>
                        <svg class="h-3.5 w-3.5 ml-1 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"></path></svg>
                    </a>
                </div>
            </div>

            <!-- 4. Interactive Pharmacy Hub -->
            <div class="card-panel p-6 rounded-3xl flex flex-col justify-between transition transform duration-200 hover:scale-105 hover:bg-white hover:shadow-lg">
                <div>
                    <!-- Visual card image for Pharmacy hub -->
                    <div class="image-zoom-container aspect-[2.1/1] w-full mb-6 relative transition transform duration-200 hover:scale-105">
                        <img src="/images/clinical_hero.png" alt="Pharmacy inventory and dispensing" class="w-full h-full object-cover rounded-2xl border border-gray-100">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/30 via-transparent to-transparent rounded-2xl"></div>
                    </div>
                    <div class="flex items-center space-x-3 mb-4">
                        <span class="p-2 rounded-xl bg-gray-100 border border-gray-200 text-gray-700">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 10.5V20a2 2 0 01-2 2H7a2 2 0 01-2-2v-9.5"></path>
                            </svg>
                        </span>
                        <h2 class="text-xl font-bold text-gray-900">Pharmacy & Dispensing Hub</h2>
                    </div>
                    <p class="text-xs text-gray-500 leading-relaxed">
                        Keep track of approved medicine prescriptions and check clinic pharmacy stock levels in real-time. Clinicians can directly submit prescription logs to the pharmacy, which pharmacy staff can dispense with a single button click, automatically updating real-time inventory lists.
                    </p>
                </div>
                <div class="mt-6 pt-4 border-t border-gray-100 flex items-center justify-between">
                    <span class="text-[10px] text-gray-400 font-mono font-semibold uppercase tracking-wider">Features: Prescription logs & stock auto-dispense</span>
                    <a href="{{ route('login') }}" class="text-xs font-semibold text-primary hover:underline flex items-center group">
                        <span>Dispense Log</span>
                        <svg class="h-3.5 w-3.5 ml-1 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"></path></svg>
                    </a>
                </div>
            </div>
        </div>
    </main>

    <!-- FOOTER -->
    @include('components.footer')

</body>
</html>
