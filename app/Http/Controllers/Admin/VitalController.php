<?php
// app/Http/Controllers/Admin/VitalController.php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Patient;
use App\Models\Vital;
use App\Services\VitalService;
use Illuminate\Http\Request;

class VitalController extends Controller
{
    protected $vitalService;

    public function __construct(VitalService $vitalService)
    {
        $this->vitalService = $vitalService;
    }

    // Show Patient Vitals Dashboard with Charts
    public function index(Patient $patient)
    {
        // Get latest 20 readings for chart
        $vitalsHistory = $patient->vitals()->latest()->take(20)->get()->reverse(); 

        return view('admin.patients.vitals', compact('patient', 'vitalsHistory'));
    }

    public function store(Request $request, Patient $patient)
    {
        $request->validate([
            'bp_systolic' => 'required|numeric|min:50|max:250',
            'bp_diastolic' => 'required|numeric|min:30|max:150',
            'heart_rate' => 'required|numeric|min:30|max:200',
            'oxygen_saturation' => 'required|numeric|min:50|max:100',
            'temperature' => 'required|numeric|min:30|max:45',
            'blood_sugar' => 'required|numeric|min:20|max:600',
        ]);

        // 1. Calculate Risk
        $riskData = $this->vitalService->calculateRisk($request->all());

        // 2. Store Vitals
        Vital::create([
            'patient_id' => $patient->id,
            'bp_systolic' => $request->bp_systolic,
            'bp_diastolic' => $request->bp_diastolic,
            'heart_rate' => $request->heart_rate,
            'oxygen_saturation' => $request->oxygen_saturation,
            'temperature' => $request->temperature,
            'blood_sugar' => $request->blood_sugar,
            'risk_score' => $riskData['score'],
            'status' => $riskData['status'],
        ]);

        // 3. Check for Critical Alert
        if ($riskData['status'] === 'critical') {
            // TODO: Dispatch Notification Event here
            return back()->with('error', 'CRITICAL ALERT: Patient condition is unstable! ' . implode(', ', $riskData['alerts']));
        }

        return back()->with('success', 'Vitals recorded successfully.');
    }
}
