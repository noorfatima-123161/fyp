<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <div class="mb-6">
        <h2 class="text-xl font-bold text-gray-900">Welcome Back</h2>
        <p class="text-xs text-gray-500 mt-1">Please sign in to access your dashboard</p>
    </div>

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <!-- Role Selection -->
        <div>
            <label for="role" class="block text-xs font-bold text-gray-500 uppercase tracking-widest">Sign In As</label>
            <select id="role" 
                    name="role" 
                    class="block mt-1.5 w-full rounded-xl bg-white border border-gray-200 text-gray-900 focus:border-primary focus:ring-1 focus:ring-primary py-2.5 px-4 text-sm transition cursor-pointer" 
                    required>
                <option value="Patient" {{ old('role') == 'Patient' ? 'selected' : '' }}>Patient Portal</option>
                <option value="Doctor" {{ old('role') == 'Doctor' ? 'selected' : '' }}>Healthcare Practitioner / Doctor</option>
                <option value="Admin" {{ old('role') == 'Admin' ? 'selected' : '' }}>System Administrator</option>
            </select>
            <x-input-error :messages="$errors->get('role')" class="mt-1" />
        </div>

        <!-- Email Address -->
        <div>
            <label for="email" class="block text-xs font-bold text-gray-500 uppercase tracking-widest">Email Address</label>
            <input id="email" 
                   type="email" 
                   name="email" 
                   value="{{ old('email') }}" 
                   placeholder="doctor@hms.com or patient@hms.com" 
                   class="block mt-1.5 w-full rounded-xl bg-white border border-gray-200 text-gray-900 placeholder-gray-400 focus:border-primary focus:ring-1 focus:ring-primary py-2.5 px-4 text-sm transition" 
                   required 
                   autofocus 
                   autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-1" />
        </div>

        <!-- Password -->
        <div>
            <div class="flex justify-between items-center">
                <label for="password" class="block text-xs font-bold text-gray-500 uppercase tracking-widest">Password</label>
                @if (Route::has('password.request'))
                    <a class="text-[11px] text-primary hover:underline font-semibold transition" href="{{ route('password.request') }}">
                        Forgot password?
                    </a>
                @endif
            </div>
            <input id="password" 
                   type="password" 
                   name="password" 
                   placeholder="&bull;&bull;&bull;&bull;&bull;&bull;&bull;&bull;" 
                   class="block mt-1.5 w-full rounded-xl bg-white border border-gray-200 text-gray-900 placeholder-gray-400 focus:border-primary focus:ring-1 focus:ring-primary py-2.5 px-4 text-sm transition" 
                   required 
                   autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-1" />
        </div>

        <!-- Remember Me -->
        <div class="flex items-center justify-between pt-1">
            <label for="remember_me" class="inline-flex items-center cursor-pointer">
                <input id="remember_me" 
                       type="checkbox" 
                       class="rounded bg-white border-gray-300 text-primary focus:ring-primary w-4 h-4 cursor-pointer" 
                       name="remember">
                <span class="ms-2 text-xs font-medium text-gray-500">Keep me signed in</span>
            </label>
        </div>

        <!-- Submit -->
        <div class="pt-2">
            <button type="submit" class="w-full bg-primary hover:bg-slate-800 text-white font-semibold py-2.5 px-4 rounded-xl shadow-sm transition duration-200 text-sm cursor-pointer">
                Sign In to CarePortal
            </button>
        </div>

        <!-- Register Redirect -->
        <div class="text-center pt-4 border-t border-gray-100 mt-4 text-xs text-gray-500">
            Don't have an account yet? 
            <a class="text-primary hover:underline font-semibold transition" href="{{ route('register') }}">
                Create account
            </a>
        </div>
    </form>
</x-guest-layout>
