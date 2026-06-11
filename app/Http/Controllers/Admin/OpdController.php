<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Appointment;
use Carbon\Carbon;

class OpdController extends Controller
{
    public function index()
    {
        // OPD = outpatient appointments (not admitted/inpatient)
        $opdAppointments = Appointment::with(['patient.user', 'doctor'])
            ->whereDate('appointment_date', '>=', Carbon::today()->subDays(30))
            ->latest('appointment_date')
            ->paginate(15);

        $todayOpdCount   = Appointment::whereDate('appointment_date', Carbon::today())->count();
        $weekOpdCount    = Appointment::whereBetween('appointment_date', [Carbon::today()->startOfWeek(), Carbon::today()->endOfWeek()])->count();
        $monthOpdCount   = Appointment::whereMonth('appointment_date', Carbon::today()->month)->count();
        $pendingCount    = Appointment::where('status', 'pending')->count();

        return view('admin.opd.index', compact('opdAppointments','todayOpdCount','weekOpdCount','monthOpdCount','pendingCount'));
    }
}
