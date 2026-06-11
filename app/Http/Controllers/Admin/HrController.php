<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\User;

class HrController extends Controller
{
    public function index()
    {
        $allStaff     = User::with('roles')->paginate(15);
        $totalStaff   = User::count();
        $totalDoctors = User::role('Doctor')->count();
        $totalPatients = User::role('Patient')->count();
        $totalAdmins  = User::role('Admin')->count();

        return view('admin.hr.index', compact('allStaff','totalStaff','totalDoctors','totalPatients','totalAdmins'));
    }
}
