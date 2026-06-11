<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\User;

class NursingController extends Controller
{
    public function index()
    {
        // Nurses - users with 'Nurse' role or any non-doctor/patient/admin staff
        $nurses = User::role('Nurse')->paginate(15);
        $totalNurses = User::role('Nurse')->count();

        return view('admin.nursing.index', compact('nurses', 'totalNurses'));
    }
}
