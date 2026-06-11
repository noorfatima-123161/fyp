<?php

// app/Http/Controllers/Admin/PatientController.php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePatientRequest;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class PatientController extends Controller
{
    public function index(Request $request)
    {
        if (auth()->user()->hasRole('Patient')) {
            abort(403, 'Unauthorized Action.');
        }

        // Eager load User relationship to show email/name
        $query = Patient::with('user')->latest();

        // SEARCH LOGIC
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('cnic', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($userQ) use ($search) {
                      $userQ->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                  });
            });
        }

        $patients = $query->paginate(10); // Pagination
        return view('admin.patients.index', compact('patients'));
    }

    public function create()
    {
        if (auth()->user()->hasRole('Patient')) {
            abort(403, 'Unauthorized Action.');
        }
        return view('admin.patients.create');
    }

    public function store(StorePatientRequest $request)
    {
        if (auth()->user()->hasRole('Patient')) {
            abort(403, 'Unauthorized Action.');
        }

        // SECURITY: Use Transaction to ensure both User and Patient are created or none.
        DB::beginTransaction();
        try {
            // 1. Create User Account
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make('password123'), // Default password
                'phone' => $request->phone,
                'cnic' => $request->cnic, // Store CNIC in users too for quick lookup
            ]);
            $user->assignRole('Patient'); // Assign Role via Spatie

            // 2. Create Patient Profile
            $user->patient()->create($request->validated());

            DB::commit();
            return redirect()->route('admin.patients.index')->with('success', 'Patient registered successfully.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error registering patient: ' . $e->getMessage());
        }
    }

    public function show(Patient $patient)
    {
        if (auth()->user()->hasRole('Patient') && auth()->user()->id !== $patient->user_id) {
            abort(403, 'Unauthorized Action.');
        }
        return view('admin.patients.show', compact('patient'));
    }
}