<?php
// app/Http/Controllers/Admin/PharmacyController.php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Medicine;
use App\Models\Prescription;
use App\Models\InventoryLog;
use App\Services\PharmacyService;
use Illuminate\Http\Request;

class PharmacyController extends Controller
{
    protected $pharmacyService;

    public function __construct(PharmacyService $pharmacyService)
    {
        $this->pharmacyService = $pharmacyService;
    }

    // Dashboard: Inventory & Pending Prescriptions
    public function index()
    {
        $user = auth()->user();
        $medicines = Medicine::all();
        
        $query = Prescription::with(['patient.user', 'medicines'])->latest();
        
        if ($user->hasRole('Patient')) {
            $patient = $user->patient;
            $patientId = $patient ? $patient->id : 0;
            $pendingPrescriptions = $query->where('patient_id', $patientId)->get();
        } elseif ($user->hasRole('Doctor')) {
            $pendingPrescriptions = $query->where('doctor_id', $user->id)->get();
        } else {
            $pendingPrescriptions = $query->where('status', 'pending')->get();
        }
        
        return view('admin.pharmacy.index', compact('medicines', 'pendingPrescriptions'));
    }

    // Add New Medicine to Inventory
    public function storeMedicine(Request $request)
    {
        Medicine::create($request->validate([
            'name' => 'required|string',
            'generic_name' => 'nullable|string',
            'stock' => 'required|integer|min:0',
            'reorder_level' => 'required|integer',
            'price' => 'required|numeric',
        ]));

        return back()->with('success', 'Medicine added to inventory.');
    }

    // Restock (Log + Update Stock)
    public function restock(Request $request, Medicine $medicine)
    {
        $qty = $request->validate(['quantity' => 'required|integer|min:1'])['quantity'];

        $medicine->increment('stock', $qty);

        InventoryLog::create([
            'medicine_id' => $medicine->id,
            'user_id' => auth()->id(),
            'type' => 'restock',
            'quantity' => $qty,
            'reason' => 'Manual Restock'
        ]);

        return back()->with('success', 'Stock updated.');
    }

    // Dispense Action
    public function dispense(Prescription $prescription)
    {
        try {
            $this->pharmacyService->dispensePrescription($prescription);
            return back()->with('success', 'Prescription dispensed successfully.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    // Simple Prescription Create (for demo purposes)
    public function createPrescription()
    {
        $patients = \App\Models\Patient::with('user')->get();
        $doctors = \App\Models\User::role('Doctor')->get();
        $medicines = Medicine::all();
        return view('admin.pharmacy.create-prescription', compact('patients', 'doctors', 'medicines'));
    }

    public function storePrescription(Request $request)
    {
        // Validation omitted for brevity, assume proper input
        $prescription = Prescription::create([
            'patient_id' => $request->patient_id,
            'doctor_id' => $request->doctor_id,
            'status' => 'pending'
        ]);

        // Attach medicines
        foreach ($request->medicines as $medId => $data) {
            if (!empty($data['quantity'])) {
                $prescription->medicines()->attach($medId, [
                    'quantity' => $data['quantity'],
                    'dosage' => $data['dosage']
                ]);
            }
        }

        $redirectRoute = auth()->user()->hasRole('Doctor') ? 'doctor.pharmacy.index' : 'admin.pharmacy.index';
        return redirect()->route($redirectRoute)->with('success', 'Prescription created.');
    }
}