<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Core Metrics | HMS</title>

    <!-- Meta Tags for SEO -->
    <meta name="description" content="View live hospital system performance metrics, diagnostic counts, and clinician response averages on HMS.">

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
                <a href="{{ route('services') }}" class="hover:text-gray-900 pb-1">Medical Services</a>
                <a href="{{ route('metrics') }}" class="text-gray-900 border-b-2 border-gray-900 pb-1">Core Metrics</a>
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

    <!-- CORE METRICS & ANALYTICS -->
    <main class="max-w-[1400px] mx-auto px-6 py-12 md:py-20 flex-1 z-10 relative w-full">
        <div class="text-center max-w-3xl mx-auto mb-16 space-y-4">
            <div class="inline-flex items-center space-x-2 px-3 py-1 rounded-full bg-gray-100 border border-gray-200">
                <span class="h-1.5 w-1.5 rounded-full bg-primary"></span>
                <span class="text-[10px] font-bold text-gray-700 tracking-wider uppercase">Real-Time Operational Audit</span>
            </div>
            <h1 class="text-3xl md:text-5xl font-bold text-gray-900 leading-tight">Clinical Quality Metrics</h1>
            <p class="text-sm text-gray-500 leading-relaxed">
                HMS maintains dynamic performance monitoring logs across all active departments. Below are clinical parameters assessing active patients, practitioner workloads, and response benchmarks.
            </p>
        </div>

        <!-- Big Visual Panel containing hms_hero_bg.png -->
        <div class="bg-primary p-6 md:p-8 rounded-3xl mb-12 relative overflow-hidden text-white shadow-lg">
            <div class="absolute inset-0 bg-gradient-to-r from-primary via-primary/95 to-transparent z-10"></div>
            <!-- Background Image -->
            <img src="/images/hms_hero_bg.png" alt="HMS Infrastructure Overview" class="absolute right-0 top-0 h-full w-2/3 object-cover opacity-20 select-none">
            
            <div class="relative z-20 max-w-lg space-y-6">
                <span class="text-[10px] bg-slate-800 text-gray-300 px-2.5 py-1 rounded border border-slate-700 font-mono tracking-widest uppercase">System Core Status</span>
                <h2 class="text-xl md:text-2xl font-bold text-white">CarePortal Infrastructure</h2>
                <p class="text-xs text-gray-300 leading-relaxed">
                    Our platform scales dynamically under a secure, integrated slate layout, assuring absolute data isolation between different hospital roles (Admins, Doctors, Patients). Each operation is logged inside a high-fidelity audit trail.
                </p>
                <div class="flex items-center space-x-4">
                    <div class="flex items-center space-x-1.5">
                        <span class="h-2 w-2 rounded-full bg-emerald-400 animate-ping"></span>
                        <span class="text-xs text-emerald-300 font-mono font-medium">99.98% Server Uptime</span>
                    </div>
                    <span class="text-slate-600">|</span>
                    <span class="text-xs text-gray-400 font-mono">HIPAA Vault Active</span>
                </div>
            </div>
        </div>

        <!-- Metrics Grid -->
        <div class="grid md:grid-cols-3 gap-6">
            <!-- Metric Card 1: Patients -->
            <div class="card-panel p-6 rounded-2xl text-left group transition transform duration-200 hover:scale-105 hover:bg-white hover:shadow-lg">
                <span class="text-xs font-mono font-bold text-primary uppercase tracking-widest block">Operational Workload</span>
                <span class="block text-4xl font-extrabold text-gray-900 mt-2">12,450+</span>
                <span class="block text-xs text-gray-500 font-medium mt-1">Active Patient Profiles</span>
                <p class="text-xs text-gray-500 mt-4 leading-relaxed">
                    Chronologically registered patient records, containing clinical history, emergency contacts, vital signs ledger, and active diagnostic reports.
                </p>
            </div>

            <!-- Metric Card 2: Clinicians -->
            <div class="card-panel p-6 rounded-2xl text-left group transition transform duration-200 hover:scale-105 hover:bg-white hover:shadow-lg">
                <span class="text-xs font-mono font-bold text-primary uppercase tracking-widest block">Active Practitioners</span>
                <span class="block text-4xl font-extrabold text-gray-900 mt-2">180+</span>
                <span class="block text-xs text-gray-500 font-medium mt-1">Verified Doctors & Staff</span>
                <p class="text-xs text-gray-500 mt-4 leading-relaxed">
                    Clinical practitioners distributed across critical departments, supported by active prescription pads, digital lab diagnostic authorization, and automated triage.
                </p>
            </div>

            <!-- Metric Card 3: AI Router -->
            <div class="card-panel p-6 rounded-2xl text-left group transition transform duration-200 hover:scale-105 hover:bg-white hover:shadow-lg">
                <span class="text-xs font-mono font-bold text-primary uppercase tracking-widest block">AI Diagnostic Speed</span>
                <span class="block text-4xl font-extrabold text-gray-900 mt-2">0.8 Seconds</span>
                <span class="block text-xs text-gray-500 font-medium mt-1">Average Response Threshold</span>
                <p class="text-xs text-gray-500 mt-4 leading-relaxed">
                    Our dynamic neural symptom classifier evaluates severe physical conditions and routes patients to triage units instantly under sub-second bounds.
                </p>
            </div>
        </div>

        <!-- System Response Audit -->
        <div class="card-panel p-6 rounded-3xl mt-12">
            <h3 class="text-md font-bold text-gray-900 mb-6 flex items-center">
                <svg class="w-5 h-5 text-primary mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 002 2h2a2 2 0 002-2z"></path></svg>
                Weekly Emergency Response Benchmark (Minutes)
            </h3>
            <!-- Chart.js Canvas -->
            <div class="w-full h-56 bg-slate-50 rounded-2xl border border-slate-200 p-4">
                <canvas id="responseChart" class="w-full h-full"></canvas>
            </div>
                <div class="mt-4 flex items-center justify-between text-xs text-gray-500 px-2">
                    <span>Average Emergency response time: <strong id="avgResponse" class="text-primary">—</strong></span>
                    <span id="metricNote">Optimized by Smart Route Router</span>
                </div>
            </div>

        </main>

        <!-- FOOTER -->
        @include('components.footer')

        <!-- Chart.js -->
        <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
        <script>
            async function loadMetrics() {
                try {
                    const res = await fetch('{{ route('metrics.data') }}');
                    const json = await res.json();

                    const ctx = document.getElementById('responseChart').getContext('2d');

                    new Chart(ctx, {
                        type: 'line',
                        data: {
                            labels: json.labels,
                            datasets: [{
                                label: 'Avg Response (minutes)',
                                data: json.data,
                                fill: true,
                                backgroundColor: 'rgba(43,51,62,0.08)',
                                borderColor: '#2b333e',
                                tension: 0.25,
                                pointRadius: 4,
                                pointBackgroundColor: '#2b333e'
                            }]
                        },
                        options: {
                            maintainAspectRatio: false,
                            scales: {
                                y: {
                                    beginAtZero: true,
                                    title: { display: true, text: 'Minutes' }
                                }
                            },
                            plugins: {
                                legend: { display: false }
                            }
                        }
                    });

                    // Update summary
                    document.getElementById('avgResponse').textContent = json.summary.average + ' minutes';
                    document.getElementById('metricNote').textContent = json.summary.total_emergencies + ' emergencies this week';
                } catch (e) {
                    console.error('Failed to load metrics', e);
                }
            }

            document.addEventListener('DOMContentLoaded', loadMetrics);
            </script>

        </body>
        </html>
