@extends(Auth::check() && Auth::user()->hasRole('Admin') ? 'layouts.admin' : (Auth::check() && Auth::user()->hasRole('Doctor') ? 'layouts.doctor' : 'layouts.patient'))
@section('title', 'Inventory')
@section('header', 'Inventory')

@section('content')
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-5">
    <div class="kpi-card flex items-center space-x-4">
        <div class="kpi-icon bg-blue-100"><svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg></div>
        <div><p class="text-xs text-slate-500 font-medium">Total Items</p><p class="text-2xl font-bold text-slate-800">{{ $totalItems }}</p></div>
    </div>
    <div class="kpi-card flex items-center space-x-4">
        <div class="kpi-icon bg-yellow-100"><svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg></div>
        <div><p class="text-xs text-slate-500 font-medium">Low Stock</p><p class="text-2xl font-bold text-slate-800">{{ $lowStock }}</p></div>
    </div>
    <div class="kpi-card flex items-center space-x-4">
        <div class="kpi-icon bg-red-100"><svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"></path></svg></div>
        <div><p class="text-xs text-slate-500 font-medium">Out of Stock</p><p class="text-2xl font-bold text-slate-800">{{ $outOfStock }}</p></div>
    </div>
    <div class="kpi-card flex items-center space-x-4">
        <div class="kpi-icon bg-green-100"><svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg></div>
        <div><p class="text-xs text-slate-500 font-medium">Total Value</p><p class="text-2xl font-bold text-slate-800">₹ {{ number_format($totalValue, 0) }}</p></div>
    </div>
</div>

<div class="section-card">
    <div class="px-5 py-4 border-b border-slate-100 flex justify-between items-center">
        <h3 class="text-sm font-bold text-slate-800">Medicine Inventory</h3>
        <a href="{{ route('admin.pharmacy.index') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-xs font-semibold transition-colors">+ Add Medicine</a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-xs">
            <thead>
                <tr class="bg-slate-50 text-slate-500 text-[11px] uppercase tracking-wider">
                    <th class="px-4 py-3 text-left font-semibold">#</th>
                    <th class="px-4 py-3 text-left font-semibold">Medicine Name</th>
                    <th class="px-4 py-3 text-left font-semibold">Category</th>
                    <th class="px-4 py-3 text-left font-semibold">Stock Qty</th>
                    <th class="px-4 py-3 text-left font-semibold">Price</th>
                    <th class="px-4 py-3 text-left font-semibold">Expiry Date</th>
                    <th class="px-4 py-3 text-left font-semibold">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @forelse($medicines as $i => $med)
                <tr class="hover:bg-slate-50">
                    <td class="px-4 py-3 text-slate-500">{{ $medicines->firstItem() + $i }}</td>
                    <td class="px-4 py-3 font-semibold text-slate-800">{{ $med->name }}</td>
                    <td class="px-4 py-3 text-slate-600">{{ $med->category ?? 'General' }}</td>
                    <td class="px-4 py-3 text-slate-700 font-semibold">{{ $med->stock_quantity }}</td>
                    <td class="px-4 py-3 text-slate-600">₹ {{ number_format($med->price, 2) }}</td>
                    <td class="px-4 py-3 text-slate-500">{{ $med->expiry_date ? \Carbon\Carbon::parse($med->expiry_date)->format('d M Y') : '—' }}</td>
                    <td class="px-4 py-3">
                        @if($med->stock_quantity == 0)
                            <span class="status-badge badge-cancelled">Out of Stock</span>
                        @elseif($med->stock_quantity <= 10)
                            <span class="status-badge badge-pending">Low Stock</span>
                        @else
                            <span class="status-badge badge-confirmed">In Stock</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="px-4 py-10 text-center text-slate-400">No medicines in inventory.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="px-5 py-3 border-t border-slate-100">{{ $medicines->links() }}</div>
</div>
@endsection
