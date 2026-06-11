<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\LabReport;

class RadiologyController extends Controller
{
    public function index()
    {
        // Radiology = lab reports with type containing 'radiology' or 'xray' or 'scan'
        $reports = LabReport::with(['patient.user'])
            ->latest()
            ->paginate(15);

        $totalReports   = LabReport::count();
        $pendingReports = LabReport::where('status', 'pending')->count();
        $doneReports    = LabReport::where('status', 'completed')->count();

        return view('admin.radiology.index', compact('reports', 'totalReports', 'pendingReports', 'doneReports'));
    }
}
