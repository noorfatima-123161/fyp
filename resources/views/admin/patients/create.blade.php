@extends(Auth::check() && Auth::user()->hasRole('Admin') ? 'layouts.admin' : (Auth::check() && Auth::user()->hasRole('Doctor') ? 'layouts.doctor' : 'layouts.patient'))

@section('title', 'Add New Patient')

@section('header', 'Register New Patient')

@section('content')
<div class="max-w-4xl mx-auto bg-white rounded-lg shadow-lg p-8">
    <form action="{{ route('admin.patients.store') }}" method="POST">
        @csrf
        
        <h3 class="text-lg font-medium leading-6 text-gray-900 mb-4 border-b pb-2">Account Information</h3>
        
        <!-- Grid Layout for Form -->
        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
            <!-- Full Name -->
            <div>
                <label for="name" class="block text-sm font-medium text-gray-700">Full Name</label>
                <input type="text" name="name" id="name" value="{{ old('name') }}" required
                       class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
            </div>

            <!-- Email -->
            <div>
                <label for="email" class="block text-sm font-medium text-gray-700">Email Address</label>
                <input type="email" name="email" id="email" value="{{ old('email') }}" required
                       class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
            </div>
        </div>

        <h3 class="text-lg font-medium leading-6 text-gray-900 mt-8 mb-4 border-b pb-2">Personal & Medical Details</h3>

        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
            <!-- CNIC -->
            <div>
                <label for="cnic" class="block text-sm font-medium text-gray-700">CNIC (XXXXX-XXXXXXX-X)</label>
                <input type="text" name="cnic" id="cnic" placeholder="38403-1234567-1" required
                       class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                @error('cnic') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- Phone -->
            <div>
                <label for="phone" class="block text-sm font-medium text-gray-700">Phone Number</label>
                <input type="text" name="phone" id="phone" required
                       class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
            </div>

            <!-- DOB -->
            <div>
                <label for="date_of_birth" class="block text-sm font-medium text-gray-700">Date of Birth</label>
                <input type="date" name="date_of_birth" id="date_of_birth" required
                       class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
            </div>

            <!-- Gender -->
            <div>
                <label for="gender" class="block text-sm font-medium text-gray-700">Gender</label>
                <select id="gender" name="gender" class="mt-1 block w-full bg-white border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                    <option value="male">Male</option>
                    <option value="female">Female</option>
                    <option value="other">Other</option>
                </select>
            </div>

            <!-- Blood Type -->
            <div>
                <label for="blood_type" class="block text-sm font-medium text-gray-700">Blood Type</label>
                <select id="blood_type" name="blood_type" class="mt-1 block w-full bg-white border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                    <option value="">Select...</option>
                    <option value="A+">A+</option>
                    <option value="A-">A-</option>
                    <option value="B+">B+</option>
                    <option value="B-">B-</option>
                    <option value="O+">O+</option>
                    <option value="O-">O-</option>
                    <option value="AB+">AB+</option>
                    <option value="AB-">AB-</option>
                </select>
            </div>

            <!-- Address (Full Width) -->
            <div class="sm:col-span-2">
                <label for="address" class="block text-sm font-medium text-gray-700">Address</label>
                <textarea id="address" name="address" rows="3" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm">{{ old('address') }}</textarea>
            </div>
            
            <!-- Allergies -->
            <div class="sm:col-span-2">
                <label for="allergies" class="block text-sm font-medium text-gray-700">Known Allergies</label>
                <input type="text" name="allergies" id="allergies" placeholder="e.g. Penicillin, Peanuts" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
            </div>
        </div>

        <h3 class="text-lg font-medium leading-6 text-gray-900 mt-8 mb-4 border-b pb-2">Emergency Contact</h3>

        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
            <div>
                <label for="emergency_contact_name" class="block text-sm font-medium text-gray-700">Contact Name</label>
                <input type="text" name="emergency_contact_name" id="emergency_contact_name" required
                       class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
            </div>
            <div>
                <label for="emergency_contact_phone" class="block text-sm font-medium text-gray-700">Contact Phone</label>
                <input type="text" name="emergency_contact_phone" id="emergency_contact_phone" required
                       class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
            </div>
        </div>

        <div class="mt-8 flex justify-end">
            <a href="{{ route('admin.patients.index') }}" class="bg-white py-2 px-4 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none mr-3">
                Cancel
            </a>
            <button type="submit" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                Save Patient
            </button>
        </div>
    </form>
</div>
@endsection
