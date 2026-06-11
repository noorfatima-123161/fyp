<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Medicine;

class InventoryController extends Controller
{
    public function index()
    {
        $medicines     = Medicine::latest()->paginate(15);
        $totalItems    = Medicine::count();
        // Count medicines where stock is less than or equal to the configured reorder level
        $lowStock      = Medicine::whereColumn('stock', '<=', 'reorder_level')->count();
        $outOfStock    = Medicine::where('stock', 0)->count();
        $totalValue    = Medicine::selectRaw('SUM(stock * price) as total')->value('total') ?? 0;

        return view('admin.inventory.index', compact('medicines','totalItems','lowStock','outOfStock','totalValue'));
    }
}
