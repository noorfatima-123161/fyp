<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>HMS - Hospital Management System</title>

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
        .home-bg {
            background-image: url('/images/homee_bg.png');
            background-size: cover;
            background-position: center;
            position: relative;
        }
    </style>
</head>
<body class="antialiased bg-gray-50 text-gray-800 font-sans min-h-screen flex flex-col">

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
                <a href="/" class="text-gray-900 border-b-2 border-gray-900 pb-1">Home</a>
                <a href="{{ route('services') }}" class="hover:text-gray-900 pb-1">Medical Services</a>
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

    <!-- HERO SECTION -->
    <div class="relative w-full h-[550px] flex items-center home-bg">
        <!-- Background handled via CSS -->
        <div class="absolute inset-0 z-0"></div>
        
        <!-- Gradient Overlay -->
        <div class="absolute inset-0 z-0 bg-gradient-to-r from-black/80 via-black/40 to-transparent"></div>

        <!-- Hero Content -->
        <div class="max-w-[1400px] mx-auto px-6 w-full relative z-10">
            <div class="max-w-2xl">
                <h1 class="text-5xl md:text-6xl font-bold text-white leading-[1.1] mb-6" style="text-shadow: 0 2px 10px rgba(0,0,0,0.5);">
                    Better Healthcare,<br>Better Tomorrow
                </h1>
                <p class="text-lg text-gray-200 mb-10 max-w-xl leading-relaxed" style="text-shadow: 0 1px 4px rgba(0,0,0,0.4);">
                    Our Hospital Management System streamlines operations, enhances patient care, and ensures a seamless healthcare experience for everyone.
                </p>
                <div class="flex items-center space-x-4">
                    <a href="{{ route('login') }}" class="flex items-center space-x-2 px-6 py-3.5 bg-primary text-white text-sm font-semibold rounded-lg hover:bg-gray-800 transition shadow-lg">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        <span>Book Appointment</span>
                    </a>
                    <a href="{{ route('services') }}" class="flex items-center space-x-2 px-6 py-3.5 bg-white text-gray-700 text-sm font-semibold border border-gray-300 rounded-lg hover:bg-gray-50 transition shadow-sm">
                        <span>Explore Services</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- FLOATING FEATURES BAR -->
    <div class="max-w-[1400px] mx-auto px-6 relative -mt-16 z-20">
        <div class="bg-white rounded-xl shadow-xl shadow-gray-200/50 p-6 flex flex-wrap md:flex-nowrap justify-between items-center divide-x divide-gray-100">
            <!-- Item -->
            <div class="flex flex-col sm:flex-row items-center sm:items-start text-center sm:text-left p-4 flex-1">
                <a href="{{ route('login') }}" class="flex items-center space-x-3">
                    <div class="p-3 bg-gray-50 rounded-lg border border-gray-100 hover:bg-white hover:shadow-lg transition transform duration-200 hover:scale-105 sm:mr-4 mb-3 sm:mb-0">
                        <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    </div>
                    <div>
                        <h4 class="text-sm font-bold text-gray-900 mb-1">Book Appointment</h4>
                        <p class="text-xs text-gray-500 leading-relaxed">Schedule appointments with ease.</p>
                    </div>
                </a>
            </div>
            <!-- Item -->
            <div class="flex flex-col sm:flex-row items-center sm:items-start text-center sm:text-left p-4 flex-1">
                <div class="p-3 bg-gray-50 rounded-lg border border-gray-100 hover:bg-white hover:shadow-lg transition transform duration-200 hover:scale-105 sm:mr-4 mb-3 sm:mb-0">
                    <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                </div>
                <div>
                    <h4 class="text-sm font-bold text-gray-900 mb-1">Find Doctors</h4>
                    <p class="text-xs text-gray-500 leading-relaxed">Connect with experienced specialists.</p>
                </div>
            </div>
            <!-- Item -->
            <div class="flex flex-col sm:flex-row items-center sm:items-start text-center sm:text-left p-4 flex-1">
                <div class="p-3 bg-gray-50 rounded-lg border border-gray-100 hover:bg-white hover:shadow-lg transition transform duration-200 hover:scale-105 sm:mr-4 mb-3 sm:mb-0">
                    <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                </div>
                <div>
                    <h4 class="text-sm font-bold text-gray-900 mb-1">View Reports</h4>
                    <p class="text-xs text-gray-500 leading-relaxed">Access and manage your medical reports.</p>
                </div>
            </div>
            <!-- Item -->
            <div class="flex flex-col sm:flex-row items-center sm:items-start text-center sm:text-left p-4 flex-1">
                <div class="p-3 bg-gray-50 rounded-lg border border-gray-100 hover:bg-white hover:shadow-lg transition transform duration-200 hover:scale-105 sm:mr-4 mb-3 sm:mb-0">
                    <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path></svg>
                </div>
                <div>
                    <h4 class="text-sm font-bold text-gray-900 mb-1">Prescriptions</h4>
                    <p class="text-xs text-gray-500 leading-relaxed">View and manage your prescriptions digitally.</p>
                </div>
            </div>
            <!-- Item -->
            <div class="flex flex-col sm:flex-row items-center sm:items-start text-center sm:text-left p-4 flex-1">
                <div class="p-3 bg-gray-50 rounded-lg border border-gray-100 hover:bg-white hover:shadow-lg transition transform duration-200 hover:scale-105 sm:mr-4 mb-3 sm:mb-0">
                    <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                </div>
                <div>
                    <h4 class="text-sm font-bold text-gray-900 mb-1">Easy Billing</h4>
                    <p class="text-xs text-gray-500 leading-relaxed">Secure and hassle-free billing experience.</p>
                </div>
            </div>
            <!-- Item -->
            <div class="flex flex-col sm:flex-row items-center sm:items-start text-center sm:text-left p-4 flex-1">
                <div class="p-3 bg-gray-50 rounded-lg border border-gray-100 hover:bg-white hover:shadow-lg transition transform duration-200 hover:scale-105 sm:mr-4 mb-3 sm:mb-0">
                    <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                </div>
                <div>
                    <h4 class="text-sm font-bold text-gray-900 mb-1">24/7 Support</h4>
                    <p class="text-xs text-gray-500 leading-relaxed">We're here to help you anytime.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- STATS BAR -->
    <div class="max-w-[1400px] mx-auto px-6 mt-8">
        <div class="bg-primary rounded-xl text-white p-8 grid grid-cols-2 md:grid-cols-5 gap-8 items-center divide-x divide-gray-600">
            <!-- Stat -->
            <div class="flex items-center space-x-4 pl-0 md:pl-4">
                <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                <div>
                    <div class="text-2xl font-bold">12,500+</div>
                    <div class="text-xs text-gray-400 font-medium mt-1">Patients Served</div>
                </div>
            </div>
            <!-- Stat -->
            <div class="flex items-center space-x-4 pl-4 md:pl-8">
                <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                <div>
                    <div class="text-2xl font-bold">320+</div>
                    <div class="text-xs text-gray-400 font-medium mt-1">Expert Doctors</div>
                </div>
            </div>
            <!-- Stat -->
            <div class="flex items-center space-x-4 pl-4 md:pl-8">
                <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                <div>
                    <div class="text-2xl font-bold">25+</div>
                    <div class="text-xs text-gray-400 font-medium mt-1">Departments</div>
                </div>
            </div>
            <!-- Stat -->
            <div class="flex items-center space-x-4 pl-4 md:pl-8">
                <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                <div>
                    <div class="text-2xl font-bold">8,750+</div>
                    <div class="text-xs text-gray-400 font-medium mt-1">Appointments</div>
                </div>
            </div>
            <!-- Stat -->
            <div class="flex items-center space-x-4 pl-4 md:pl-8">
                <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z"></path></svg>
                <div>
                    <div class="text-2xl font-bold">99.8%</div>
                    <div class="text-xs text-gray-400 font-medium mt-1">System Uptime</div>
                </div>
            </div>
        </div>
    </div>

    <!-- MAIN CONTENT TWO COLUMNS -->
    <div class="max-w-[1400px] mx-auto px-6 mt-8 mb-8 grid lg:grid-cols-2 gap-8 flex-1">
        <!-- Why Choose Us -->
        <div class="bg-white rounded-xl border border-gray-200 p-8">
            <h3 class="text-xl font-bold text-gray-900 mb-2">Why Choose Us?</h3>
            <p class="text-sm text-gray-500 mb-8 max-w-md">We leverage advanced technology and a patient-first approach to deliver efficient, reliable, and personalized healthcare services.</p>
            
            <div class="grid grid-cols-2 gap-8">
                <div class="flex items-start space-x-4">
                    <div class="p-2 bg-gray-50 rounded-full border border-gray-200 shrink-0">
                        <svg class="w-5 h-5 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                    </div>
                    <div>
                        <h4 class="text-sm font-bold text-gray-900 mb-1">Secure & Private</h4>
                        <p class="text-xs text-gray-500 leading-relaxed">Your data is safe with industry-leading security.</p>
                    </div>
                </div>
                <div class="flex items-start space-x-4">
                    <div class="p-2 bg-gray-50 rounded-full border border-gray-200 shrink-0">
                        <svg class="w-5 h-5 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <div>
                        <h4 class="text-sm font-bold text-gray-900 mb-1">Save Time</h4>
                        <p class="text-xs text-gray-500 leading-relaxed">Quick appointments and reduced waiting time.</p>
                    </div>
                </div>
                <div class="flex items-start space-x-4">
                    <div class="p-2 bg-gray-50 rounded-full border border-gray-200 shrink-0">
                        <svg class="w-5 h-5 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                    </div>
                    <div>
                        <h4 class="text-sm font-bold text-gray-900 mb-1">Better Care</h4>
                        <p class="text-xs text-gray-500 leading-relaxed">Personalized care for better health outcomes.</p>
                    </div>
                </div>
                <div class="flex items-start space-x-4">
                    <div class="p-2 bg-gray-50 rounded-full border border-gray-200 shrink-0">
                        <svg class="w-5 h-5 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                    </div>
                    <div>
                        <h4 class="text-sm font-bold text-gray-900 mb-1">Smart Technology</h4>
                        <p class="text-xs text-gray-500 leading-relaxed">Modern tools for smarter hospital management.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Latest Announcements -->
        <div class="bg-white rounded-xl border border-gray-200 p-8">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-xl font-bold text-gray-900">Latest Announcements</h3>
                <a href="#" class="text-sm font-semibold text-gray-500 hover:text-gray-900">View All</a>
            </div>
            
            <div class="space-y-4">
                <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg border border-gray-100 hover:bg-white hover:shadow-lg transition transform duration-200 hover:scale-105">
                    <div class="flex items-center space-x-4">
                        <svg class="w-5 h-5 text-gray-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"></path></svg>
                        <span class="text-sm text-gray-700 font-medium">Our new Cardiology department is now open with advanced facilities.</span>
                    </div>
                    <span class="text-xs text-gray-400 shrink-0 ml-4">May 24, 2024</span>
                </div>
                
                <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg border border-gray-100 hover:bg-white hover:shadow-lg transition transform duration-200 hover:scale-105">
                    <div class="flex items-center space-x-4">
                        <svg class="w-5 h-5 text-gray-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"></path></svg>
                        <span class="text-sm text-gray-700 font-medium">Free health check-up camp on 1st June 2024. Book your slot now!</span>
                    </div>
                    <span class="text-xs text-gray-400 shrink-0 ml-4">May 20, 2024</span>
                </div>
                
                <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg border border-gray-100 hover:bg-white hover:shadow-lg transition transform duration-200 hover:scale-105">
                    <div class="flex items-center space-x-4">
                        <svg class="w-5 h-5 text-gray-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"></path></svg>
                        <span class="text-sm text-gray-700 font-medium">We've upgraded our lab services for faster and more accurate reports.</span>
                    </div>
                    <span class="text-xs text-gray-400 shrink-0 ml-4">May 15, 2024</span>
                </div>
            </div>
        </div>
    </div>

    <!-- BOTTOM BADGES -->
    <div class="max-w-[1400px] mx-auto px-6 mb-12">
        <div class="bg-gray-100 rounded-xl p-8 flex flex-col lg:flex-row items-center justify-between gap-8 border border-gray-200">
            
            <div class="flex items-center space-x-6">
                <div class="p-4 bg-white rounded-full shadow-sm">
                    <svg class="w-10 h-10 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                </div>
                <div>
                    <h3 class="text-lg font-bold text-gray-900 mb-1">Healthcare That Cares</h3>
                    <p class="text-sm text-gray-500 max-w-sm">Our mission is to deliver accessible, affordable, and compassionate healthcare for a healthier tomorrow.</p>
                </div>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
                <div class="flex items-center space-x-3">
                    <div class="p-2 bg-white rounded-full shadow-sm border border-gray-100">
                        <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                    </div>
                    <div>
                        <h4 class="text-xs font-bold text-gray-900">Patient First</h4>
                        <p class="text-[10px] text-gray-500">Your health is our top priority.</p>
                    </div>
                </div>
                <div class="flex items-center space-x-3">
                    <div class="p-2 bg-white rounded-full shadow-sm border border-gray-100">
                        <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                    </div>
                    <div>
                        <h4 class="text-xs font-bold text-gray-900">Trusted Care</h4>
                        <p class="text-[10px] text-gray-500">Reliable care you can trust.</p>
                    </div>
                </div>
                <div class="flex items-center space-x-3">
                    <div class="p-2 bg-white rounded-full shadow-sm border border-gray-100">
                        <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    </div>
                    <div>
                        <h4 class="text-xs font-bold text-gray-900">Community Focus</h4>
                        <p class="text-[10px] text-gray-500">Building a healthier community.</p>
                    </div>
                </div>
                <div class="flex items-center space-x-3">
                    <div class="p-2 bg-white rounded-full shadow-sm border border-gray-100">
                        <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m10.5-2a1 1 0 01-1 1h-4a1 1 0 01-1-1v-4a1 1 0 011-1h4a1 1 0 011 1v4z"></path></svg>
                    </div>
                    <div>
                        <h4 class="text-xs font-bold text-gray-900">Excellence</h4>
                        <p class="text-[10px] text-gray-500">Committed to clinical excellence.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

@include('components.footer')

<x-chatbot />

</body>
</html>
