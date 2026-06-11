<?php
// app/Http/Controllers/Admin/EmergencyController.php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EmergencyCase;
use App\Models\Patient;
use App\Services\EmergencyService;
use Illuminate\Http\Request;

class EmergencyController extends Controller
{
    protected $emergencyService;

    public function __construct(EmergencyService $emergencyService)
    {
        $this->emergencyService = $emergencyService;
    }

    // Triage Board View
    public function index()
    {
        // Sort by Priority (P1 first), then latest
        $cases = EmergencyCase::with(['patient.user', 'doctor', 'bed'])
                              ->orderByRaw("FIELD(priority, 'P1', 'P2', 'P3')") // MySQL specific sorting
                              ->orderBy('created_at', 'desc')
                              ->get();

        $patients = Patient::with('user')->get();
        
        $beds = \App\Models\Bed::with('emergencyCase.patient.user')->get();
        $stats = [
            'total' => $beds->count(),
            'occupied' => $beds->where('status', 'occupied')->count(),
            'available' => $beds->where('status', 'available')->count(),
            'maintenance' => $beds->where('status', 'maintenance')->count(),
        ];
        
        return view('admin.emergency.triage', compact('cases', 'patients', 'beds', 'stats'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'priority' => 'required|in:P1,P2,P3',
            'symptoms' => 'required|string',
        ]);

        try {
            $case = $this->emergencyService->admitEmergency($request->all());
            return back()->with('success', "Patient Admitted to Bed: {$case->bed->bed_number}");
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function discharge(EmergencyCase $case)
    {
        $this->emergencyService->dischargePatient($case);
        return back()->with('success', 'Patient Discharged. Bed Freed.');
    }

    public function storeBed(Request $request)
    {
        $request->validate([
            'bed_number' => 'required|string|unique:beds,bed_number',
            'ward_type' => 'required|in:ICU,Emergency,General,Private'
        ]);

        \App\Models\Bed::create([
            'bed_number' => $request->bed_number,
            'ward_type' => $request->ward_type,
            'status' => 'available'
        ]);

        return back()->with('success', 'New bed added to the ward successfully.');
    }

    public function destroyBed(\App\Models\Bed $bed)
    {
        if ($bed->status === 'occupied') {
            return back()->with('error', 'Cannot remove an occupied bed.');
        }
        $bed->delete();
        return back()->with('success', 'Bed removed from the ward.');
    }
}