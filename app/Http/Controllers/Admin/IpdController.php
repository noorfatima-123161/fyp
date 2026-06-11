<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Bed;
use App\Models\EmergencyCase;

class IpdController extends Controller
{
    public function index()
    {
        // Beds with their emergency case -> patient -> user
        $occupiedBeds  = Bed::with('emergencyCase.patient.user')->where('status', 'occupied')->get();
        $availableBeds = Bed::where('status', 'available')->count();
        $totalBeds     = Bed::count();
        $occupiedCount = $occupiedBeds->count();

        // Recent emergency/admitted cases
        $admittedCases = EmergencyCase::with(['patient.user', 'doctor', 'bed'])
            ->where('status', 'admitted')
            ->latest()
            ->paginate(15);

        return view('admin.ipd.index', compact('occupiedBeds','availableBeds','totalBeds','occupiedCount','admittedCases'));
    }
}
