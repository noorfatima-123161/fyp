<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Contact & Support | HMS</title>

    <!-- Google Fonts: Inter -->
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
        :root {
            --color-bg: #f8fafc;
            --color-card: #ffffff;
            --color-border: #e2e8f0;
            --color-primary: #2b333e;
            --font-inter: 'Inter', sans-serif;
        }

        body {
            font-family: var(--font-inter);
            background-color: var(--color-bg);
            color: #1e293b;
            overflow-x: hidden;
        }

        .card-panel {
            background: var(--color-card);
            border: 1px solid var(--color-border);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
        }
    </style>
</head>
<body class="antialiased relative min-h-screen flex flex-col justify-between">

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
                <a href="{{ route('services') }}" class="hover:text-gray-900 pb-1">Medical Services</a>
                <a href="{{ route('metrics') }}" class="hover:text-gray-900 pb-1">Core Metrics</a>
                <a href="{{ route('contact') }}" class="text-gray-900 border-b-2 border-gray-900 pb-1">Contact & Support</a>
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

    <!-- CONTENT WRAPPER -->
    <main class="max-w-[1400px] mx-auto px-6 py-12 md:py-20 z-10 w-full grid md:grid-cols-12 gap-10">
        
        <!-- LEFT COLUMN: EMERGENCY DETAILS -->
        <div class="md:col-span-5 flex flex-col justify-between space-y-8">
            <div>
                <div class="inline-flex items-center space-x-2 px-3 py-1 rounded-full bg-rose-50 border border-rose-200 mb-4">
                    <span class="h-2 w-2 rounded-full bg-rose-500 animate-ping"></span>
                    <span class="text-[10px] font-bold text-rose-600 tracking-wider uppercase">Emergency Hotline Available</span>
                </div>
                <h1 class="text-3xl md:text-4xl font-bold text-gray-900 leading-tight">
                    Get in Touch with our <span class="text-primary">Support Wing</span>
                </h1>
                <p class="mt-4 text-xs text-gray-500 leading-relaxed">
                    Have questions about portal registries, billing procedures, or consultation pad schedules? Fill out the clinical request form. If this is a life-threatening medical emergency, call the direct dispatch line immediately.
                </p>
            </div>

            <!-- Direct details -->
            <div class="space-y-6">
                <div class="card-panel p-5 rounded-2xl border-rose-200 bg-rose-50/30">
                    <span class="block text-[10px] font-bold text-rose-500 uppercase tracking-widest font-mono">Emergency Dispatch Line</span>
                    <a href="tel:+18005559111" class="text-xl md:text-2xl font-bold text-rose-600 hover:text-rose-700 transition-colors block mt-1">+1 (800) 555-9111</a>
                    <span class="text-[11px] text-gray-400 block mt-1">24/7 prioritized acute care ambulance dispatch services</span>
                </div>

                <div class="card-panel p-5 rounded-2xl">
                    <span class="block text-[10px] font-bold text-gray-500 uppercase tracking-widest font-mono">Support Email</span>
                    <a href="mailto:support@hmscareportal.com" class="text-base font-semibold text-primary hover:underline mt-1 block">support@hmscareportal.com</a>
                    <span class="text-[11px] text-gray-400 block mt-1">Standard response timeline is under 4 working hours</span>
                </div>

                <div class="card-panel p-5 rounded-2xl">
                    <span class="block text-[10px] font-bold text-gray-500 uppercase tracking-widest font-mono">Main Campus Address</span>
                    <span class="text-sm font-semibold text-gray-800 mt-1 block">742 Medical Center Blvd, Clinic Suite 10, New York</span>
                    <span class="text-[11px] text-gray-400 block mt-1">Monday - Sunday: 8:00 AM - 10:00 PM EST</span>
                </div>
            </div>
        </div>

        <!-- RIGHT COLUMN: INTERACTIVE FORM -->
        <div class="md:col-span-7">
            <div class="card-panel p-8 rounded-3xl relative overflow-hidden">
                <h2 class="text-lg font-bold text-gray-900 mb-6">Submit Support Ticket</h2>

                @if(session('success'))
                    <div class="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-600 text-xs flex items-center space-x-2">
                        <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                <form action="{{ route('contact.submit') }}" method="POST" class="space-y-5">
                    @csrf
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="name" class="block text-[11px] font-semibold text-gray-500 uppercase tracking-wider mb-1.5">Full Name</label>
                            <input type="text" id="name" name="name" required class="w-full bg-white border border-gray-200 rounded-xl px-4 py-3 text-xs text-gray-900 focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-colors" placeholder="Dr./Mr./Ms. Patient">
                        </div>
                        <div>
                            <label for="email" class="block text-[11px] font-semibold text-gray-500 uppercase tracking-wider mb-1.5">Email Address</label>
                            <input type="email" id="email" name="email" required class="w-full bg-white border border-gray-200 rounded-xl px-4 py-3 text-xs text-gray-900 focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-colors" placeholder="you@carespace.com">
                        </div>
                    </div>

                    <div>
                        <label for="reason" class="block text-[11px] font-semibold text-gray-500 uppercase tracking-wider mb-1.5">Inquiry Urgency Class</label>
                        <select id="reason" name="reason" required class="w-full bg-white border border-gray-200 rounded-xl px-4 py-3 text-xs text-gray-900 focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-colors">
                            <option value="general">General Clinic Inquiry</option>
                            <option value="portal">Patient Portal Registration / Log In Assistance</option>
                            <option value="billing">Invoice Payment & Insurance Billing Claims</option>
                            <option value="critical">Critical Practitioner Queue Dispute</option>
                        </select>
                    </div>

                    <div>
                        <label for="message" class="block text-[11px] font-semibold text-gray-500 uppercase tracking-wider mb-1.5">Explain details</label>
                        <textarea id="message" name="message" rows="5" required class="w-full bg-white border border-gray-200 rounded-xl px-4 py-3 text-xs text-gray-900 focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-colors" placeholder="Please describe your clinical support inquiry..."></textarea>
                    </div>

                    <div>
                        <button type="submit" class="w-full py-4 text-xs font-bold text-white bg-primary rounded-xl hover:bg-slate-800 transition-all hover:scale-[1.01] cursor-pointer shadow-sm">
                            Submit Support Request
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </main>

    <!-- FOOTER -->
    @include('components.footer')

</body>
</html>
