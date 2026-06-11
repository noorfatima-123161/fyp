@extends(Auth::check() && Auth::user()->hasRole('Admin') ? 'layouts.admin' : (Auth::check() && Auth::user()->hasRole('Doctor') ? 'layouts.doctor' : 'layouts.patient'))
@section('title', 'Settings')
@section('header', 'Settings')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-5">

    <!-- Hospital Info -->
    <div class="section-card p-6 lg:col-span-2">
        <h3 class="text-sm font-bold text-slate-800 mb-5">Hospital Information</h3>
        <form class="space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Hospital Name</label>
                    <input type="text" value="Hospital Management System" class="w-full px-3 py-2 border border-slate-200 rounded-lg text-sm focus:outline-none focus:border-blue-400">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Phone Number</label>
                    <input type="text" value="+92 300 1234567" class="w-full px-3 py-2 border border-slate-200 rounded-lg text-sm focus:outline-none focus:border-blue-400">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Email Address</label>
                    <input type="email" value="admin@hms.com" class="w-full px-3 py-2 border border-slate-200 rounded-lg text-sm focus:outline-none focus:border-blue-400">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Website</label>
                    <input type="url" value="https://hms.example.com" class="w-full px-3 py-2 border border-slate-200 rounded-lg text-sm focus:outline-none focus:border-blue-400">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Address</label>
                    <textarea rows="2" class="w-full px-3 py-2 border border-slate-200 rounded-lg text-sm focus:outline-none focus:border-blue-400">123 Medical Center Road, Lahore, Pakistan</textarea>
                </div>
            </div>
            <button type="button" class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg text-xs font-semibold transition-colors">Save Changes</button>
        </form>
    </div>

    <!-- Quick Settings -->
    <div class="space-y-5">
        <!-- Notification Settings -->
        <div class="section-card p-6">
            <h3 class="text-sm font-bold text-slate-800 mb-4">Notification Settings</h3>
            <div class="space-y-3">
                <label class="flex items-center justify-between cursor-pointer">
                    <span class="text-xs text-slate-600 font-medium">Email Notifications</span>
                    <div class="relative">
                        <input type="checkbox" checked class="sr-only peer">
                        <div class="w-9 h-5 bg-slate-200 rounded-full peer peer-checked:bg-blue-600 peer-checked:after:translate-x-full after:content-[''] after:absolute after:top-0.5 after:left-[2px] after:bg-white after:rounded-full after:h-4 after:w-4 after:transition-all"></div>
                    </div>
                </label>
                <label class="flex items-center justify-between cursor-pointer">
                    <span class="text-xs text-slate-600 font-medium">SMS Alerts</span>
                    <div class="relative">
                        <input type="checkbox" class="sr-only peer">
                        <div class="w-9 h-5 bg-slate-200 rounded-full peer peer-checked:bg-blue-600 peer-checked:after:translate-x-full after:content-[''] after:absolute after:top-0.5 after:left-[2px] after:bg-white after:rounded-full after:h-4 after:w-4 after:transition-all"></div>
                    </div>
                </label>
                <label class="flex items-center justify-between cursor-pointer">
                    <span class="text-xs text-slate-600 font-medium">Appointment Reminders</span>
                    <div class="relative">
                        <input type="checkbox" checked class="sr-only peer">
                        <div class="w-9 h-5 bg-slate-200 rounded-full peer peer-checked:bg-blue-600 peer-checked:after:translate-x-full after:content-[''] after:absolute after:top-0.5 after:left-[2px] after:bg-white after:rounded-full after:h-4 after:w-4 after:transition-all"></div>
                    </div>
                </label>
            </div>
        </div>

        <!-- System Info -->
        <div class="section-card p-6">
            <h3 class="text-sm font-bold text-slate-800 mb-4">System Information</h3>
            <div class="space-y-2 text-xs">
                <div class="flex justify-between"><span class="text-slate-500">Laravel Version</span><span class="font-semibold text-slate-700">{{ app()->version() }}</span></div>
                <div class="flex justify-between"><span class="text-slate-500">PHP Version</span><span class="font-semibold text-slate-700">{{ phpversion() }}</span></div>
                <div class="flex justify-between"><span class="text-slate-500">App Environment</span><span class="font-semibold text-slate-700">{{ app()->environment() }}</span></div>
                <div class="flex justify-between"><span class="text-slate-500">Server Time</span><span class="font-semibold text-slate-700">{{ now()->format('d M Y, h:i A') }}</span></div>
            </div>
        </div>

        <!-- Danger Zone -->
        <div class="section-card p-6 border-red-200">
            <h3 class="text-sm font-bold text-red-600 mb-3">Danger Zone</h3>
            <p class="text-xs text-slate-500 mb-3">Clearing caches will remove all compiled views and cached data.</p>
            <button type="button" class="bg-red-50 hover:bg-red-100 text-red-600 border border-red-200 px-4 py-2 rounded-lg text-xs font-semibold transition-colors">Clear All Caches</button>
        </div>
    </div>
</div>
@endsection
