@extends(Auth::check() && Auth::user()->hasRole('Admin') ? 'layouts.admin' : (Auth::check() && Auth::user()->hasRole('Doctor') ? 'layouts.doctor' : 'layouts.patient'))
@section('header', "Invoice: {$invoice->invoice_number}")

@php
    $role = 'admin';
    if (Auth::user()->hasRole('Doctor')) {
        $role = 'doctor';
    } elseif (Auth::user()->hasRole('Patient')) {
        $role = 'patient';
    }
@endphp

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- LEFT: Invoice Details -->
    <div class="lg:col-span-2 space-y-6">
        <div class="bg-white rounded-lg shadow p-8 border-t-4 border-blue-600">
            <div class="flex justify-between items-start mb-8">
                <div>
                    <h1 class="text-3xl font-bold text-gray-800">INVOICE</h1>
                    <p class="text-gray-500">#{{ $invoice->invoice_number }}</p>
                </div>
                <div class="text-right">
                    <p class="font-bold text-gray-900">{{ $invoice->patient->user->name }}</p>
                    <p class="text-sm text-gray-500">{{ $invoice->patient->address }}</p>
                </div>
            </div>

            <table class="w-full mb-8">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="text-left py-2 px-4">Description</th>
                        <th class="text-center py-2 px-4">Qty</th>
                        <th class="text-right py-2 px-4">Price</th>
                        <th class="text-right py-2 px-4">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($invoice->items as $item)
                        <tr class="border-b">
                            <td class="py-3 px-4">{{ $item->description }}</td>
                            <td class="text-center py-3 px-4">{{ $item->quantity }}</td>
                            <td class="text-right py-3 px-4">${{ number_format($item->unit_price, 2) }}</td>
                            <td class="text-right py-3 px-4 font-medium">${{ number_format($item->sub_total, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="flex justify-end">
                <div class="w-1/2">
                    <div class="flex justify-between py-2">
                        <span>Sub Total:</span>
                        <span>${{ number_format($invoice->sub_total, 2) }}</span>
                    </div>
                    <div class="flex justify-between py-2 text-red-600">
                        <span>Discount:</span>
                        <span>-${{ number_format($invoice->discount, 2) }}</span>
                    </div>
                    <div class="flex justify-between py-2 text-gray-600">
                        <span>Tax:</span>
                        <span>+${{ number_format($invoice->tax, 2) }}</span>
                    </div>
                    <div class="flex justify-between py-4 border-t-2 border-gray-800 font-bold text-xl">
                        <span>Total Due:</span>
                        <span>${{ number_format($invoice->total_amount, 2) }}</span>
                    </div>
                </div>
            </div>
            
            <div class="mt-8 flex justify-end">
                <a href="{{ route($role . '.billing.pdf', $invoice) }}" class="bg-gray-800 text-white px-4 py-2 rounded hover:bg-gray-900 font-bold">Download PDF</a>
            </div>
        </div>
    </div>

    <!-- RIGHT: Payment Panel -->
    <div class="lg:col-span-1 space-y-6">
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="font-bold text-lg mb-4 border-b pb-2">Record Payment</h3>
            
            @if($invoice->balance > 0)
                <form action="{{ route($role . '.billing.payment', $invoice) }}" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label class="block text-sm text-gray-700 mb-1">Amount Due</label>
                        <div class="text-2xl font-bold text-red-600">${{ number_format($invoice->balance, 2) }}</div>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm text-gray-700 mb-1">Amount to Pay</label>
                        <input type="number" name="amount" step="0.01" max="{{ $invoice->balance }}" required class="w-full border rounded p-2">
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm text-gray-700 mb-1">Method</label>
                        <select name="method" class="w-full border rounded p-2">
                            <option value="cash">Cash</option>
                            <option value="credit_card">Credit Card</option>
                            <option value="insurance">Insurance</option>
                        </select>
                    </div>

                    <button type="submit" class="w-full bg-green-600 text-white py-2 rounded hover:bg-green-700">Confirm Payment</button>
                </form>
            @else
                <div class="text-center py-8 text-green-600 font-bold">
                    <svg class="w-16 h-16 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    Invoice Fully Paid
                </div>
            @endif
        </div>

        <!-- Payment History -->
        <div class="bg-white rounded-lg shadow p-6">
            <h4 class="font-bold text-sm mb-3 text-gray-500 uppercase">Payment History</h4>
            @foreach($invoice->payments as $pay)
                <div class="flex justify-between items-center py-2 border-b last:border-0">
                    <div>
                        <div class="font-medium">${{ number_format($pay->amount, 2) }}</div>
                        <div class="text-xs text-gray-400">{{ $pay->created_at->format('M d, H:i') }} by {{ $pay->user->name }}</div>
                    </div>
                    <span class="text-xs bg-gray-100 px-2 py-1 rounded">{{ $pay->method }}</span>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
