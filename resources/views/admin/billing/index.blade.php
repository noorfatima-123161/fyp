@extends(Auth::check() && Auth::user()->hasRole('Admin') ? 'layouts.admin' : (Auth::check() && Auth::user()->hasRole('Doctor') ? 'layouts.doctor' : 'layouts.patient'))

@section('title', 'Billing & Invoices')

@section('header', 'Financial Overview')

@php
    $role = 'admin';
    if (Auth::user()->hasRole('Doctor')) {
        $role = 'doctor';
    } elseif (Auth::user()->hasRole('Patient')) {
        $role = 'patient';
    }
@endphp

@section('content')
@if(Auth::user()->hasRole('Admin'))
<div class="flex justify-end mb-6">
    <a href="{{ route('admin.billing.create') }}" class="bg-green-600 text-white px-4 py-2 rounded shadow hover:bg-green-700">
        + Create Invoice
    </a>
</div>
@endif

<div class="bg-white rounded-lg shadow overflow-hidden">
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-800 text-white">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium uppercase">Invoice #</th>
                <th class="px-6 py-3 text-left text-xs font-medium uppercase">Patient</th>
                <th class="px-6 py-3 text-right text-xs font-medium uppercase">Total</th>
                <th class="px-6 py-3 text-right text-xs font-medium uppercase">Paid</th>
                <th class="px-6 py-3 text-right text-xs font-medium uppercase">Balance</th>
                <th class="px-6 py-3 text-center text-xs font-medium uppercase">Status</th>
                <th class="px-6 py-3 text-right text-xs font-medium uppercase">Action</th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
            @foreach($invoices as $inv)
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                        {{ $inv->invoice_number }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        {{ $inv->patient->user->name }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 text-right">
                        ${{ number_format($inv->total_amount, 2) }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-green-600 text-right">
                        ${{ number_format($inv->paid_amount, 2) }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-gray-900 text-right">
                        ${{ number_format($inv->balance, 2) }}
                        @if($inv->is_overdue)
                            <span class="block text-xs text-red-500 font-normal">Overdue</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-center">
                        @if($inv->status == 'paid')
                            <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">Paid</span>
                        @elseif($inv->status == 'partial')
                            <span class="px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-800">Partial</span>
                        @else
                            <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-800">Unpaid</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                        <a href="{{ route($role . '.billing.show', $inv) }}" class="text-blue-600 hover:text-blue-900 font-bold">View / Pay</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
