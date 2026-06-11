<?php
// app/Http/Controllers/Admin/AppointmentController.php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Patient;
use App\Models\User;
use App\Services\AppointmentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AppointmentController extends Controller
{
    protected $appointmentService;

    public function __construct(AppointmentService $appointmentService)
    {
        $this->appointmentService = $appointmentService;
    }

    public function index(Request $request)
    {
        $user = auth()->user();
        $query = Appointment::with(['patient.user', 'doctor'])->latest();

        if ($user->hasRole('Patient')) {
            $patient = $user->patient;
            $patientId = $patient ? $patient->id : 0;
            $query->where('patient_id', $patientId);
        } elseif ($user->hasRole('Doctor')) {
            $query->where('doctor_id', $user->id);
        }

        if ($request->date) {
            $query->where('appointment_date', $request->date);
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        $appointments = $query->paginate(15);
        
        // Get data for dropdowns
        if ($user->hasRole('Patient')) {
            $patients = Patient::with('user')->where('id', $user->patient->id ?? 0)->get();
        } else {
            $patients = Patient::with('user')->get();
        }
        $doctors = User::role('Doctor')->with('schedules')->get();

        return view('admin.appointments.index', compact('appointments', 'patients', 'doctors'));
    }

    public function store(Request $request)
    {
        $user = auth()->user();
        if ($user->hasRole('Patient')) {
            $patient = $user->patient;
            $request->merge(['patient_id' => $patient ? $patient->id : 0]);
        }

        $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'doctor_id' => 'required|exists:users,id',
            'appointment_date' => 'required|date|after:today',
            'appointment_time' => 'required',
            'reason' => 'nullable|string',
        ]);

        try {
            DB::beginTransaction();
            
            $appointment = $this->appointmentService->bookAppointment($request->all());
            
            // TODO: Dispatch Notification Event here
            
            DB::commit();
            return back()->with('success', "Appointment Booked! Queue No: {$appointment->queue_number}");

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage())->withInput();
        }
    }

    public function updateStatus(Request $request, Appointment $appointment)
    {
        $request->validate(['status' => 'required|in:scheduled,completed,cancelled']);
        
        $appointment->update(['status' => $request->status]);
        return back()->with('success', 'Status updated.');
    }

    public function create()
    {
        // For standard UI, you can return a view, but usually we just do it via a modal in the index.
        // I will return a redirect or an empty view to prevent undefined method errors.
        return redirect()->route('admin.appointments.index')->with('success', 'Please use the Add Appointment modal on the index page.');
    }

    public function show(Appointment $appointment)
    {
        return view('admin.appointments.show', compact('appointment'));
    }

    public function edit(Appointment $appointment)
    {
        // Redirect to index since edit might be via modal
        return redirect()->route('admin.appointments.index');
    }

    public function update(Request $request, Appointment $appointment)
    {
        // Simple update
        return redirect()->route('admin.appointments.index');
    }

    public function destroy(Appointment $appointment)
    {
        $appointment->delete();
        return back()->with('success', 'Appointment removed.');
    }
}