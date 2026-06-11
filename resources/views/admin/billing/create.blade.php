@extends(Auth::check() && Auth::user()->hasRole('Admin') ? 'layouts.admin' : (Auth::check() && Auth::user()->hasRole('Doctor') ? 'layouts.doctor' : 'layouts.patient'))
@section('header', 'Create New Invoice')
@section('content')
<div class="max-w-4xl mx-auto bg-white p-6 rounded shadow">
    <form action="{{ route('admin.billing.store') }}" method="POST">
        @csrf
        <!-- Patient & Dates -->
        <div class="grid grid-cols-2 gap-6 mb-6">
            <div>
                <label class="block text-sm font-bold mb-1">Patient</label>
                <select name="patient_id" required class="w-full border rounded p-2">
                    @foreach($patients as $p)
                        <option value="{{ $p->id }}">{{ $p->user->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-bold mb-1">Due Date</label>
                <input type="date" name="due_date" value="{{ now()->addDays(7)->format('Y-m-d') }}" class="w-full border rounded p-2">
            </div>
        </div>

        <!-- Line Items -->
        <div class="mb-6">
            <label class="block text-sm font-bold mb-2">Invoice Items</label>
            <div id="items-container">
                <!-- Dynamic Rows go here -->
            </div>
            <button type="button" onclick="addItemRow()" class="text-blue-600 text-sm font-bold mt-2 hover:underline">+ Add Item</button>
        </div>

        <!-- Summary -->
        <div class="grid grid-cols-3 gap-4 mb-6 bg-gray-50 p-4 rounded">
            <div>
                <label class="block text-xs text-gray-500">Discount ($)</label>
                <input type="number" name="discount" value="0" class="w-full border rounded p-1">
            </div>
            <div>
                <label class="block text-xs text-gray-500">Tax ($)</label>
                <input type="number" name="tax" value="0" class="w-full border rounded p-1">
            </div>
            <div>
                <label class="block text-xs text-gray-500">Notes</label>
                <input type="text" name="notes" class="w-full border rounded p-1">
            </div>
        </div>

        <button type="submit" class="w-full bg-blue-600 text-white py-3 rounded font-bold hover:bg-blue-700">Generate Invoice</button>
    </form>
</div>

<script>
    function addItemRow() {
        const container = document.getElementById('items-container');
        const div = document.createElement('div');
        div.className = "grid grid-cols-12 gap-2 mb-2 items-end";
        div.innerHTML = `
            <div class="col-span-6">
                <input type="text" name="items[][description]" placeholder="Description (e.g. Consultation)" required class="w-full border rounded p-2 text-sm">
            </div>
            <div class="col-span-2">
                <input type="number" name="items[][quantity]" value="1" min="1" class="w-full border rounded p-2 text-sm">
            </div>
            <div class="col-span-3">
                <input type="number" name="items[][unit_price]" placeholder="Price" step="0.01" required class="w-full border rounded p-2 text-sm">
            </div>
            <div class="col-span-1">
                <button type="button" onclick="this.parentElement.remove()" class="text-red-500 font-bold">x</button>
            </div>
        `;
        container.appendChild(div);
    }
    // Add one row by default
    addItemRow();
</script>
@endsection
