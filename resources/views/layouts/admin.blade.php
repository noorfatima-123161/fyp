<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Hospital Management System | @yield('title', 'Dashboard')</title>
    
    <!-- Tailwind CSS (via CDN) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        sidebar: '#1a3a6b',
                        'sidebar-dark': '#142d56',
                        'sidebar-active': '#2563eb',
                    }
                }
            }
        }
    </script>
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Alpine.js for Interactivity -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f1f5f9; }
        ::-webkit-scrollbar { width: 4px; height: 4px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #94a3b8; border-radius: 4px; }
        
        .sidebar-link {
            display: flex;
            align-items: center;
            padding: 8px 14px;
            border-radius: 6px;
            color: #94a3b8;
            font-size: 13px;
            font-weight: 500;
            transition: all 0.15s ease;
            text-decoration: none;
        }
        .sidebar-link:hover { background: rgba(255,255,255,0.08); color: #ffffff; }
        .sidebar-link.active { background: #2563eb; color: #ffffff; }
        .sidebar-link svg { width: 16px; height: 16px; margin-right: 10px; flex-shrink: 0; }
        
        .sidebar-section {
            font-size: 10px;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #475569;
            font-weight: 600;
            padding: 12px 14px 4px;
        }
        
        .kpi-card { background: white; border-radius: 10px; padding: 20px; border: 1px solid #e2e8f0; }
        .kpi-icon { width: 48px; height: 48px; border-radius: 10px; display: flex; align-items: center; justify-content: center; }
        
        .section-card { background: white; border-radius: 10px; border: 1px solid #e2e8f0; }
        
        .status-badge {
            display: inline-flex; align-items: center;
            padding: 2px 10px; border-radius: 999px;
            font-size: 11px; font-weight: 600;
        }
        .badge-confirmed { background: #dcfce7; color: #16a34a; }
        .badge-pending   { background: #fef9c3; color: #b45309; }
        .badge-cancelled { background: #fee2e2; color: #dc2626; }
        .badge-paid      { background: #dcfce7; color: #16a34a; }
        .badge-unpaid    { background: #fef9c3; color: #b45309; }
        .badge-partial   { background: #fff7ed; color: #ea580c; }
    </style>
    @stack('styles')
</head>
<body class="antialiased h-screen flex overflow-hidden" x-data="{ sidebarOpen: false }">

    <!-- ======================== SIDEBAR ======================== -->
    <aside class="w-52 bg-[#1a3a6b] flex-shrink-0 hidden md:flex flex-col z-20 overflow-y-auto" style="min-width:13rem">
        <!-- Logo -->
        <div class="flex items-center px-4 py-4 border-b border-white/10">
            <div class="w-9 h-9 rounded-lg bg-white/15 flex items-center justify-center mr-3 flex-shrink-0">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                </svg>
            </div>
            <div>
                <p class="text-white font-bold text-sm leading-tight">HOSPITAL</p>
                <p class="text-blue-300 text-[10px] font-medium">MANAGEMENT SYSTEM</p>
            </div>
        </div>

        <!-- Navigation -->
        @php
            $role = strtolower(Auth::user()->getRoleNames()->first() ?? 'admin');
            $dashboardRoute = $role . '.dashboard';
        @endphp
        <nav class="flex-1 py-3 px-2 space-y-0.5">

            <!-- Dashboard -->
            <a href="{{ route($dashboardRoute) }}" class="sidebar-link {{ request()->routeIs('*.dashboard') ? 'active' : '' }}">
                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                Dashboard
            </a>

            <!-- Patient Management -->
            <a href="{{ route($role . '.patients.index') }}" class="sidebar-link {{ request()->routeIs('*.patients.*') ? 'active' : '' }}">
                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                Patient Management
            </a>

            <!-- Appointment -->
            <a href="{{ route($role . '.appointments.index') }}" class="sidebar-link {{ request()->routeIs('*.appointments.*') ? 'active' : '' }}">
                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                Appointment
            </a>

            <!-- OPD Management -->
            <a href="{{ route('admin.opd.index') }}" class="sidebar-link {{ request()->routeIs('admin.opd.*') ? 'active' : '' }}">
                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                OPD Management
            </a>

            <!-- IPD Management -->
            <a href="{{ route('admin.ipd.index') }}" class="sidebar-link {{ request()->routeIs('admin.ipd.*') ? 'active' : '' }}">
                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                IPD Management
            </a>

            <!-- Billing & Invoice -->
            <a href="{{ route($role . '.billing.index') }}" class="sidebar-link {{ request()->routeIs('*.billing.*') ? 'active' : '' }}">
                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l3.5-2 3.5 2 3.5-2 3.5 2z"></path></svg>
                Billing &amp; Invoice
            </a>

            <!-- Pharmacy -->
            <a href="{{ route($role . '.pharmacy.index') }}" class="sidebar-link {{ request()->routeIs('*.pharmacy.*') ? 'active' : '' }}">
                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                Pharmacy
            </a>

            <!-- Laboratory -->
            <a href="{{ route($role . '.lab.index') }}" class="sidebar-link {{ request()->routeIs('*.lab.*') ? 'active' : '' }}">
                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path></svg>
                Laboratory
            </a>

            <!-- Radiology -->
            <a href="{{ route('admin.radiology.index') }}" class="sidebar-link {{ request()->routeIs('admin.radiology.*') ? 'active' : '' }}">
                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                Radiology
            </a>

            <!-- Doctors -->
            <a href="{{ route('admin.doctors.index') }}" class="sidebar-link {{ request()->routeIs('admin.doctors.*') ? 'active' : '' }}">
                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                Doctors
            </a>

            <!-- Nursing Staff -->
            <a href="{{ route('admin.nursing.index') }}" class="sidebar-link {{ request()->routeIs('admin.nursing.*') ? 'active' : '' }}">
                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                Nursing Staff
            </a>

            <!-- Human Resources -->
            <a href="{{ route('admin.hr.index') }}" class="sidebar-link {{ request()->routeIs('admin.hr.*') ? 'active' : '' }}">
                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                Human Resources
            </a>

            <!-- Reports -->
            <a href="{{ route('admin.reports.index') }}" class="sidebar-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                Reports
            </a>

            <!-- Inventory -->
            <a href="{{ route('admin.inventory.index') }}" class="sidebar-link {{ request()->routeIs('admin.inventory.*') ? 'active' : '' }}">
                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                Inventory
            </a>

            <!-- Support Tickets -->
            <a href="{{ route('admin.support-tickets.index') }}" class="sidebar-link {{ request()->routeIs('admin.support-tickets.*') ? 'active' : '' }}">
                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                Support Tickets
            </a>

            <!-- Settings -->
            <a href="{{ route('admin.settings.index') }}" class="sidebar-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                Settings
            </a>

            <!-- Logout -->
            <form action="{{ route('logout') }}" method="POST" class="mt-2">
                @csrf
                <button type="submit" class="sidebar-link w-full text-left hover:bg-red-500/20 hover:text-red-300">
                    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                    Logout
                </button>
            </form>
        </nav>
    </aside>

    <!-- MOBILE SIDEBAR DRAWER -->
    <div x-show="sidebarOpen" class="md:hidden fixed inset-0 flex z-40" x-transition style="display:none">
        <div class="fixed inset-0 bg-black/60" @click="sidebarOpen = false"></div>
        <div class="relative flex flex-col w-52 bg-[#1a3a6b] pt-4 pb-4 overflow-y-auto">
            <div class="flex items-center px-4 mb-4">
                <span class="text-white font-bold text-sm">HMS Portal</span>
                <button @click="sidebarOpen = false" class="ml-auto text-white">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
            <nav class="px-2 space-y-0.5">
                <a href="{{ route($dashboardRoute) }}" class="sidebar-link">Dashboard</a>
                <a href="{{ route($role . '.patients.index') }}" class="sidebar-link">Patient Management</a>
                <a href="{{ route($role . '.appointments.index') }}" class="sidebar-link">Appointment</a>
                <a href="{{ route('admin.opd.index') }}" class="sidebar-link">OPD Management</a>
                <a href="{{ route('admin.ipd.index') }}" class="sidebar-link">IPD Management</a>
                <a href="{{ route($role . '.billing.index') }}" class="sidebar-link">Billing &amp; Invoice</a>
                <a href="{{ route($role . '.pharmacy.index') }}" class="sidebar-link">Pharmacy</a>
                <a href="{{ route($role . '.lab.index') }}" class="sidebar-link">Laboratory</a>
                <a href="{{ route('admin.radiology.index') }}" class="sidebar-link">Radiology</a>
                <a href="{{ route('admin.doctors.index') }}" class="sidebar-link">Doctors</a>
                <a href="{{ route('admin.nursing.index') }}" class="sidebar-link">Nursing Staff</a>
                <a href="{{ route('admin.hr.index') }}" class="sidebar-link">Human Resources</a>
                <a href="{{ route('admin.reports.index') }}" class="sidebar-link">Reports</a>
                <a href="{{ route('admin.inventory.index') }}" class="sidebar-link">Inventory</a>
                <a href="{{ route('admin.support-tickets.index') }}" class="sidebar-link">Support Tickets</a>
                <a href="{{ route('admin.settings.index') }}" class="sidebar-link">Settings</a>
            </nav>
        </div>
    </div>

    <!-- MAIN CONTENT WRAPPER -->
    <div class="flex-1 flex flex-col h-screen overflow-hidden">

        <!-- TOP NAVBAR -->
        <header class="h-14 bg-white border-b border-slate-200 flex items-center justify-between px-6 z-10 flex-shrink-0">
            <div class="flex items-center space-x-4">
                <button @click="sidebarOpen = true" class="md:hidden text-slate-500">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                </button>
                <!-- Page Title -->
                <h2 class="text-base font-semibold text-slate-800">@yield('header', 'Dashboard')</h2>
            </div>

            <!-- Search Bar -->
            <div class="hidden md:flex flex-1 max-w-md mx-8">
                <div class="relative w-full">
                    <input type="text" placeholder="Search (e.g. Patient, Invoice, Report)" 
                           class="w-full pl-4 pr-10 py-2 text-sm border border-slate-200 rounded-lg focus:outline-none focus:border-blue-400 bg-slate-50">
                    <svg class="absolute right-3 top-2.5 w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </div>
            </div>

            <!-- Right: Bell + User -->
            <div class="flex items-center space-x-3">
                <!-- Notification Bell -->
                <div class="relative" x-data="{ open: false }">
                    <button @click="open = !open" class="relative p-2 rounded-lg text-slate-500 hover:bg-slate-100 transition-colors">
                        @php $unreadCount = Auth::user()->notifications->where('read_at', null)->count(); @endphp
                        @if($unreadCount > 0)
                            <span class="absolute top-1 right-1 w-4 h-4 bg-red-500 text-white text-[9px] font-bold rounded-full flex items-center justify-center">{{ $unreadCount }}</span>
                        @endif
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                    </button>
                    <div x-show="open" @click.outside="open = false" class="absolute right-0 mt-2 w-72 bg-white border border-slate-200 rounded-xl shadow-xl z-50" style="display:none" x-transition>
                        <div class="px-4 py-3 border-b border-slate-100 font-semibold text-xs text-slate-700 uppercase tracking-wider">Notifications</div>
                        <div class="max-h-60 overflow-y-auto">
                            @forelse(Auth::user()->notifications->take(5) as $n)
                                <a href="{{ $n->data['link'] ?? '#' }}" class="block px-4 py-3 hover:bg-slate-50 text-xs text-slate-600 border-b border-slate-50 {{ $n->read_at ? 'opacity-60' : '' }}">
                                    {{ $n->data['message'] ?? '' }}
                                    <span class="block text-[10px] text-slate-400 mt-0.5">{{ $n->created_at->diffForHumans() }}</span>
                                </a>
                            @empty
                                <div class="px-4 py-5 text-xs text-center text-slate-400">No notifications</div>
                            @endforelse
                        </div>
                    </div>
                </div>

                <!-- User Avatar -->
                <div class="flex items-center space-x-2">
                    <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=1a3a6b&color=fff&bold=true" class="w-8 h-8 rounded-full border-2 border-slate-200" alt="Avatar">
                    <div class="hidden md:block">
                        <p class="text-xs font-semibold text-slate-700 leading-tight">{{ Auth::user()->name }}</p>
                        <p class="text-[10px] text-slate-400">{{ Auth::user()->getRoleNames()->first() ?? 'Admin' }}</p>
                    </div>
                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </div>
            </div>
        </header>

        <!-- SCROLLABLE CONTENT AREA -->
        <main class="flex-1 overflow-x-hidden overflow-y-auto bg-slate-50 p-5">

            <!-- Flash Messages -->
            @if(session('success'))
                <div class="mb-4 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg text-sm flex items-center space-x-2">
                    <svg class="w-4 h-4 text-green-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif
            @if(session('error'))
                <div class="mb-4 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg text-sm flex items-center space-x-2">
                    <svg class="w-4 h-4 text-red-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    <span>{{ session('error') }}</span>
                </div>
            @endif
            @if($errors->any())
                <div class="mb-4 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg text-sm">
                    <ul class="list-disc list-inside space-y-1">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

@stack('scripts')
</body>
</html>