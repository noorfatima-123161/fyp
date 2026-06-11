@extends(Auth::check() && Auth::user()->hasRole('Admin') ? 'layouts.admin' : (Auth::check() && Auth::user()->hasRole('Doctor') ? 'layouts.doctor' : 'layouts.patient'))

@section('title', 'Pharmacy & Inventory')

@section('header', 'Pharmacy Management')

@php
    $role = 'admin';
    if (Auth::user()->hasRole('Doctor')) {
        $role = 'doctor';
    } elseif (Auth::user()->hasRole('Patient')) {
        $role = 'patient';
    }
@endphp

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
    
    <!-- LEFT: INVENTORY MANAGEMENT -->
    <div class="space-y-6">
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2">Medicine Inventory</h3>
            
            @if(Auth::user()->hasRole('Admin'))
            <!-- Add Medicine Form -->
            <form action="{{ route('admin.pharmacy.store-medicine') }}" method="POST" class="grid grid-cols-2 gap-3 mb-6 bg-gray-50 p-4 rounded">
                @csrf
                <input type="text" name="name" placeholder="Medicine Name" required class="border rounded p-2 col-span-2">
                <input type="text" name="generic_name" placeholder="Generic Name" class="border rounded p-2 col-span-2">
                <input type="number" name="stock" placeholder="Stock" required class="border rounded p-2">
                <input type="number" name="reorder_level" placeholder="Reorder Lvl" value="10" required class="border rounded p-2">
                <input type="number" step="0.01" name="price" placeholder="Price ($)" required class="border rounded p-2 col-span-2">
                <button type="submit" class="bg-blue-600 text-white py-2 rounded col-span-2 hover:bg-blue-700">Add Medicine</button>
            </form>
            @endif

            <!-- Inventory Table -->
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead>
                        <tr class="bg-gray-100">
                            <th class="px-3 py-2 text-left">Name</th>
                            <th class="px-3 py-2 text-center">Stock</th>
                            <th class="px-3 py-2 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach($medicines as $med)
                            <tr class="{{ $med->isLowStock() ? 'bg-red-50' : '' }}">
                                <td class="px-3 py-2">
                                    <div class="font-medium">{{ $med->name }}</div>
                                    @if($med->isLowStock())
                                        <span class="text-xs text-red-600 font-bold">Low Stock!</span>
                                    @endif
                                </td>
                                <td class="px-3 py-2 text-center font-mono {{ $med->stock == 0 ? 'text-red-600 font-bold' : '' }}">
                                    {{ $med->stock }}
                                </td>
                                <td class="px-3 py-2 text-right">
                                    @if(Auth::user()->hasRole('Admin'))
                                    <form action="{{ route('admin.pharmacy.restock', $med) }}" method="POST" class="flex justify-end">
                                        @csrf
                                        <input type="number" name="quantity" value="10" class="w-16 border rounded text-center text-xs py-1">
                                        <button type="submit" class="ml-2 text-green-600 hover:text-green-800 font-bold">+</button>
                                    </form>
                                    @else
                                    <span class="text-xs text-gray-500">View Only</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- RIGHT: PRESCRIPTION QUEUE -->
    <div class="bg-white rounded-lg shadow flex flex-col h-full">
        <div class="p-6 border-b flex justify-between items-center bg-gray-50 rounded-t-lg">
            <h3 class="text-lg font-bold text-gray-800">Pending Prescriptions</h3>
            @if(Auth::user()->hasAnyRole(['Admin', 'Doctor']))
            <a href="{{ route($role . '.pharmacy.create-prescription') }}" class="text-blue-600 text-sm hover:underline">+ New Rx</a>
            @endif
        </div>

        <div class="p-6 flex-1 overflow-y-auto">
            @forelse($pendingPrescriptions as $rx)
                <div class="border border-gray-200 rounded-lg p-4 mb-4 shadow-sm hover:shadow-md transition">
                    <div class="flex justify-between items-start mb-2">
                        <div>
                            <h4 class="font-bold text-gray-900">{{ $rx->patient->user->name }}</h4>
                            <p class="text-xs text-gray-500">Dr. {{ $rx->doctor->name }} | {{ $rx->created_at->diffForHumans() }}</p>
                        </div>
                        <span class="bg-yellow-100 text-yellow-800 text-xs px-2 py-1 rounded-full">Pending</span>
                    </div>

                    <!-- Medicines List -->
                    <ul class="list-disc list-inside text-sm text-gray-700 mb-4 bg-gray-50 p-3 rounded">
                        @foreach($rx->medicines as $med)
                            <li>
                                {{ $med->name }} 
                                <span class="text-gray-500">({{ $med->pivot->dosage }})</span>
                                <span class="font-bold">x{{ $med->pivot->quantity }}</span>
                            </li>
                        @endforeach
                    </ul>

                    <!-- Dispense Button -->
                    @if(Auth::user()->hasAnyRole(['Admin', 'Doctor']))
                    <form action="{{ route($role . '.pharmacy.dispense', $rx) }}" method="POST" onsubmit="return confirm('Dispense these medicines? Stock will be deducted.');">
                        @csrf
                        <button type="submit" class="w-full bg-green-600 text-white py-2 rounded font-medium hover:bg-green-700 flex justify-center items-center">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            Dispense Now
                        </button>
                    </form>
                    @endif
                </div>
            @empty
                <div class="text-center text-gray-500 py-10">No pending prescriptions.</div>
            @endforelse
        </div>
    </div>
</div>
@endsection
