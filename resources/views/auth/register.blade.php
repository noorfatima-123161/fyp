<x-guest-layout>
    <div class="mb-6">
        <h2 class="text-xl font-bold text-gray-900">Create CarePortal Account</h2>
        <p class="text-xs text-gray-500 mt-1">Register today to secure your portal directory</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        <!-- Name -->
        <div>
            <label for="name" class="block text-xs font-bold text-gray-500 uppercase tracking-widest">Full Name</label>
            <input id="name" 
                   type="text" 
                   name="name" 
                   value="{{ old('name') }}" 
                   placeholder="Dr. Sarah Connor or James Cole" 
                   class="block mt-1.5 w-full rounded-xl bg-white border border-gray-200 text-gray-900 placeholder-gray-400 focus:border-primary focus:ring-1 focus:ring-primary py-2.5 px-4 text-sm transition" 
                   required 
                   autofocus 
                   autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-1" />
        </div>

        <!-- Email Address -->
        <div>
            <label for="email" class="block text-xs font-bold text-gray-500 uppercase tracking-widest">Email Address</label>
            <input id="email" 
                   type="email" 
                   name="email" 
                   value="{{ old('email') }}" 
                   placeholder="sarah.connor@care.com" 
                   class="block mt-1.5 w-full rounded-xl bg-white border border-gray-200 text-gray-900 placeholder-gray-400 focus:border-primary focus:ring-1 focus:ring-primary py-2.5 px-4 text-sm transition" 
                   required 
                   autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-1" />
        </div>

        <!-- Role Selection -->
        <div>
            <label for="role" class="block text-xs font-bold text-gray-500 uppercase tracking-widest">Register Account As</label>
            <select id="role" 
                    name="role" 
                    class="block mt-1.5 w-full rounded-xl bg-white border border-gray-200 text-gray-900 focus:border-primary focus:ring-1 focus:ring-primary py-2.5 px-4 text-sm transition cursor-pointer" 
                    required>
                <option value="Patient" {{ old('role') == 'Patient' ? 'selected' : '' }}>Patient Portal (Book appointments, view prescriptions & diagnostics)</option>
                <option value="Doctor" {{ old('role') == 'Doctor' ? 'selected' : '' }}>Healthcare Practitioner / Doctor (Consultations & prescription pad)</option>
                <option value="Admin" {{ old('role') == 'Admin' ? 'selected' : '' }}>System Administrator (Full access clinical control panel)</option>
            </select>
            <x-input-error :messages="$errors->get('role')" class="mt-1" />
        </div>

        <!-- Password -->
        <div>
            <label for="password" class="block text-xs font-bold text-gray-500 uppercase tracking-widest">Password</label>
            <input id="password" 
                   type="password" 
                   name="password" 
                   placeholder="Minimum 8 characters" 
                   class="block mt-1.5 w-full rounded-xl bg-white border border-gray-200 text-gray-900 placeholder-gray-400 focus:border-primary focus:ring-1 focus:ring-primary py-2.5 px-4 text-sm transition" 
                   required 
                   autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-1" />
        </div>

        <!-- Confirm Password -->
        <div>
            <label for="password_confirmation" class="block text-xs font-bold text-gray-500 uppercase tracking-widest">Confirm Password</label>
            <input id="password_confirmation" 
                   type="password" 
                   name="password_confirmation" 
                   placeholder="Re-enter password" 
                   class="block mt-1.5 w-full rounded-xl bg-white border border-gray-200 text-gray-900 placeholder-gray-400 focus:border-primary focus:ring-1 focus:ring-primary py-2.5 px-4 text-sm transition" 
                   required 
                   autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1" />
        </div>

        <!-- Submit -->
        <div class="pt-2">
            <button type="submit" class="w-full bg-primary hover:bg-slate-800 text-white font-semibold py-2.5 px-4 rounded-xl shadow-sm transition duration-200 text-sm cursor-pointer">
                Create Account & Join
            </button>
        </div>

        <!-- Login Redirect -->
        <div class="text-center pt-4 border-t border-gray-100 mt-4 text-xs text-gray-500">
            Already have an account? 
            <a class="text-primary hover:underline font-semibold transition" href="{{ route('login') }}">
                Sign in
            </a>
        </div>
    </form>
</x-guest-layout>
