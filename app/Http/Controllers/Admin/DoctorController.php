<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class DoctorController extends Controller
{
    public function index()
    {
        // Get all users who have the role 'Doctor'
        $doctors = User::role('Doctor')->get();

        return view('admin.doctors.index', compact('doctors'));
    }
}
