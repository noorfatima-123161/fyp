<?php
// app/Http/Controllers/Admin/LabController.php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LabReport;
use App\Models\Patient;
use App\Services\LabService;
use Illuminate\Http\Request;
use PDF; // Imported from Barryvdh\DomPDF\Facade

class LabController extends Controller
{
    protected $labService;

    public function __construct(LabService $labService)
    {
        $this->labService = $labService;
    }

    // List all tests
    public function index()
    {
        $user = auth()->user();
        $query = LabReport::with(['patient.user', 'doctor'])->latest();

        if ($user->hasRole('Patient')) {
            $patient = $user->patient;
            $patientId = $patient ? $patient->id : 0;
            $query->where('patient_id', $patientId);
        } elseif ($user->hasRole('Doctor')) {
            $query->where('doctor_id', $user->id);
        }

        $reports = $query->get();
        return view('admin.lab.index', compact('reports'));
    }

    // Form to Request Test
    public function create()
    {
        $patients = Patient::with('user')->get();
        $doctors = \App\Models\User::role('Doctor')->get();
        return view('admin.lab.create', compact('patients', 'doctors'));
    }

    // Store Request
    public function store(Request $request)
    {
        $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'doctor_id' => 'required|exists:users,id',
            'test_name' => 'required|string',
        ]);

        LabReport::create($request->all());
        
        $role = auth()->user()->hasRole('Doctor') ? 'doctor' : 'admin';
        return redirect()->route($role . '.lab.index')->with('success', 'Lab Test Requested.');
    }

    // Form to Enter Results
    public function edit(LabReport $report)
    {
        $user = auth()->user();
        if ($user->hasRole('Patient')) {
            abort(403, 'Unauthorized Action.');
        } elseif ($user->hasRole('Doctor')) {
            if ($report->doctor_id != $user->id) {
                abort(403, 'Unauthorized Action.');
            }
        }
        return view('admin.lab.edit', compact('report'));
    }

    // Save Results & Analyze
    public function update(Request $request, LabReport $report)
    {
        $user = auth()->user();
        if ($user->hasRole('Patient')) {
            abort(403, 'Unauthorized Action.');
        } elseif ($user->hasRole('Doctor')) {
            if ($report->doctor_id != $user->id) {
                abort(403, 'Unauthorized Action.');
            }
        }

        $results = [
            'hemoglobin' => $request->hemoglobin,
            'wbc' => $request->wbc,
            'platelets' => $request->platelets,
        ];

        $isAbnormal = $this->labService->analyzeResults($report->test_name, $results);

        $report->update([
            'result_data' => $results,
            'notes' => $request->notes,
            'is_abnormal' => $isAbnormal,
            'status' => 'completed'
        ]);

        return redirect()->route(auth()->user()->hasRole('Doctor') ? 'doctor.lab.index' : 'admin.lab.index')->with('success', 'Results saved. Report generated.');
    }

    // Download PDF
    public function downloadPDF(LabReport $report)
    {
        $user = auth()->user();
        if ($user->hasRole('Patient')) {
            $patient = $user->patient;
            $patientId = $patient ? $patient->id : 0;
            if ($report->patient_id != $patientId) {
                abort(403, 'Unauthorized Action.');
            }
        } elseif ($user->hasRole('Doctor')) {
            if ($report->doctor_id != $user->id) {
                abort(403, 'Unauthorized Action.');
            }
        }

        // Share data to view
        $data = [
            'report' => $report,
            'date' => now()->format('d M Y')
        ];
        
        // Load view and pass data
        $pdf = PDF::loadView('admin.lab.pdf_template', $data);
        
        // Download file
        return $pdf->download("Lab_Report_{$report->id}.pdf");
    }
}