<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Department;
use Illuminate\Http\Request;

class DepartmentController extends Controller
{
    public function index()
    {
        // Get all departments with their head doctor if assigned
        $departments = Department::with('headDoctor')->get();

        return view('admin.departments.index', compact('departments'));
    }
}
