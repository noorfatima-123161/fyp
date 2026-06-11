<?php

use App\Http\Controllers\Admin\AiController;
use App\Http\Controllers\Admin\AppointmentController;
use App\Http\Controllers\Admin\BillingController;
use App\Http\Controllers\Admin\EmergencyController;
use App\Http\Controllers\Admin\LabController;
use App\Http\Controllers\Admin\PharmacyController;
use App\Http\Controllers\Admin\PatientController;
use App\Http\Controllers\Admin\VitalController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Admin\SupportTicketController;
use Illuminate\Support\Facades\Route;

// Auth Routes (Breeze)
require __DIR__.'/auth.php';

Route::get('/', function () {
    return view('welcome');
});

Route::get('/services', function () {
    return view('services');
})->name('services');

Route::get('/metrics', function () {
    return view('metrics');
})->name('metrics');

// Metrics API for charts
Route::get('/metrics/data', [\App\Http\Controllers\MetricsController::class, 'data'])->name('metrics.data');

Route::get('/contact', function () {
    return view('contact');
})->name('contact');

// Contact form submission handler
use Illuminate\Http\Request;

Route::post('/contact', function (Request $request) {
    $data = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|max:255',
        'reason' => 'required|string|max:255',
        'message' => 'required|string|max:2000',
    ]);

    // Send email to admin
    // Persist ticket to DB
    try {
        \App\Models\SupportTicket::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'reason' => $data['reason'],
            'message' => $data['message'],
            'status' => 'open'
        ]);
    } catch (\Throwable $e) {
        logger()->error('Failed to save support ticket: ' . $e->getMessage());
    }

    // Send email to admin (best-effort)
    try {
        $admin = env('ADMIN_EMAIL', config('mail.from.address'));
        if ($admin) {
            \Illuminate\Support\Facades\Mail::to($admin)->send(new \App\Mail\SupportRequestReceived($data));
        }
    } catch (\Throwable $e) {
        // Log but continue to provide user feedback
        logger()->error('Failed to send support email: ' . $e->getMessage());
    }

    return back()->with('success', 'Support request submitted. Our team will respond shortly.');
})->name('contact.submit');

Route::get('/dashboard', function () {
    $user = auth()->user();
    if ($user->hasRole('Admin')) {
        return redirect()->route('admin.dashboard');
    } elseif ($user->hasRole('Doctor')) {
        return redirect()->route('doctor.dashboard');
    } elseif ($user->hasRole('Patient')) {
        return redirect()->route('patient.dashboard');
    }
    // Fallback gateway
    return redirect()->route('admin.dashboard');
})->middleware(['auth'])->name('dashboard');

// SHARED PROTECTED ROUTES (Chat & Telemedicine)
Route::middleware(['auth'])->group(function () {
    // Chat
    Route::get('/chat', [\App\Http\Controllers\ChatController::class, 'index'])->name('chat.index');
    Route::post('/chat/start', [\App\Http\Controllers\ChatController::class, 'start'])->name('chat.start');
    Route::get('/chat/{conversation}/messages', [\App\Http\Controllers\ChatController::class, 'fetchMessages'])->name('chat.messages');
    Route::post('/chat/{conversation}/messages', [\App\Http\Controllers\ChatController::class, 'sendMessage'])->name('chat.send');

    // Telemedicine
    Route::post('/telemedicine/generate', [\App\Http\Controllers\TelemedicineController::class, 'generateRoom'])->name('telemedicine.generate');
    Route::get('/telemedicine/room/{session}', [\App\Http\Controllers\TelemedicineController::class, 'room'])->name('telemedicine.room');

    // Profile
    Route::get('/profile', [\App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [\App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [\App\Http\Controllers\ProfileController::class, 'destroy'])->name('profile.destroy');
});

// PROTECTED DOCTOR ROUTES
Route::middleware(['auth', 'role:Doctor'])->prefix('doctor')->name('doctor.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'doctorDashboard'])->name('dashboard');
    
    // Patients (View Only)
    Route::resource('patients', PatientController::class)->only(['index', 'show']);
    Route::get('patients/{patient}/vitals', [VitalController::class, 'index'])->name('patients.vitals');
    Route::post('patients/{patient}/vitals', [VitalController::class, 'store'])->name('patients.vitals.store');

    // Appointments
    Route::resource('appointments', AppointmentController::class)->only(['index', 'store']);
    Route::post('appointments/{appointment}/status', [AppointmentController::class, 'updateStatus'])->name('appointments.status');

    // Emergency Triage
    Route::prefix('emergency')->name('emergency.')->group(function () {
        Route::get('/triage', [EmergencyController::class, 'index'])->name('triage');
        Route::post('/admit', [EmergencyController::class, 'store'])->name('store');
        Route::post('/{case}/discharge', [EmergencyController::class, 'discharge'])->name('discharge');
        Route::post('/beds', [EmergencyController::class, 'storeBed'])->name('beds.store');
        Route::delete('/beds/{bed}', [EmergencyController::class, 'destroyBed'])->name('beds.destroy');
    });

    // Lab Reports
    Route::prefix('lab')->name('lab.')->group(function () {
        Route::get('/', [LabController::class, 'index'])->name('index');
        Route::get('/create', [LabController::class, 'create'])->name('create');
        Route::post('/', [LabController::class, 'store'])->name('store');
        Route::get('/{report}/edit', [LabController::class, 'edit'])->name('edit');
        Route::put('/{report}', [LabController::class, 'update'])->name('update');
        Route::get('/{report}/pdf', [LabController::class, 'downloadPDF'])->name('pdf');
    });

    // Additional missing sidebar links
    Route::get('/medical-records', function() { return redirect()->route('doctor.patients.index'); })->name('records.index');
    Route::get('/schedules', [\App\Http\Controllers\Admin\ScheduleController::class, 'index'])->name('schedules.index');
    Route::get('/messages', function() { return redirect()->route('chat.index'); })->name('messages.index');
    Route::get('/billing', [\App\Http\Controllers\Admin\BillingController::class, 'index'])->name('billing.index');
    Route::get('/profile', function() { return redirect()->route('profile.edit'); })->name('profile.index');
    Route::get('/settings', [\App\Http\Controllers\Admin\SettingController::class, 'index'])->name('settings.index');

    // Pharmacy
    Route::prefix('pharmacy')->name('pharmacy.')->group(function () {
        Route::get('/', [PharmacyController::class, 'index'])->name('index');
        Route::get('/prescription/create', [PharmacyController::class, 'createPrescription'])->name('create-prescription');
        Route::post('/prescription', [PharmacyController::class, 'storePrescription'])->name('store-prescription');
        Route::post('/prescription/{prescription}/dispense', [PharmacyController::class, 'dispense'])->name('dispense');
    });

    // AI
    Route::prefix('ai')->name('ai.')->group(function () {
        Route::get('/symptom-checker', [AiController::class, 'index'])->name('checker');
        Route::post('/diagnose', [AiController::class, 'diagnose'])->name('diagnose');
    });
});

// PROTECTED PATIENT ROUTES
Route::middleware(['auth', 'role:Patient'])->prefix('patient')->name('patient.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'patientDashboard'])->name('dashboard');
    
    // Personal Appointments
    Route::resource('appointments', AppointmentController::class)->only(['index', 'store']);

    // Personal Labs
    Route::prefix('lab')->name('lab.')->group(function () {
        Route::get('/', [LabController::class, 'index'])->name('index');
        Route::get('/{report}/pdf', [LabController::class, 'downloadPDF'])->name('pdf');
    });

    // Personal Pharmacy Prescriptions
    Route::prefix('pharmacy')->name('pharmacy.')->group(function () {
        Route::get('/', [PharmacyController::class, 'index'])->name('index');
    });

    // Personal Invoices & Payments
    Route::prefix('billing')->name('billing.')->group(function () {
        Route::get('/', [BillingController::class, 'index'])->name('index');
        Route::get('/{invoice}', [BillingController::class, 'show'])->name('show');
        Route::post('/{invoice}/payment', [BillingController::class, 'addPayment'])->name('payment');
        Route::get('/{invoice}/pdf', [BillingController::class, 'downloadPDF'])->name('pdf');
    });

    // AI
    Route::prefix('ai')->name('ai.')->group(function () {
        Route::get('/symptom-checker', [\App\Http\Controllers\AIDiagnosticController::class, 'index'])->name('checker');
        Route::post('/diagnose', [\App\Http\Controllers\AIDiagnosticController::class, 'analyze'])->name('diagnose');
    });

    // Additional missing sidebar links
    Route::get('/doctors', [\App\Http\Controllers\Admin\DoctorController::class, 'index'])->name('doctors.index');
    Route::get('/medical-records', function() { return redirect()->route('patient.lab.index'); })->name('records.index');
    Route::get('/messages', function() { return redirect()->route('chat.index'); })->name('messages.index');
    Route::get('/profile', function() { return redirect()->route('profile.edit'); })->name('profile.index');
});

// PROTECTED ADMIN ROUTES
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'adminDashboard'])->name('dashboard');

    // Schedules
    Route::get('/schedules', [\App\Http\Controllers\Admin\ScheduleController::class, 'index'])->name('schedules.index');
    Route::post('/schedules', [\App\Http\Controllers\Admin\ScheduleController::class, 'store'])->name('schedules.store');

    // Patients
    Route::resource('patients', PatientController::class);
    Route::get('patients/{patient}/vitals', [VitalController::class, 'index'])->name('patients.vitals');
    Route::post('patients/{patient}/vitals', [VitalController::class, 'store'])->name('patients.vitals.store');

    // Doctors
    Route::get('/doctors', [\App\Http\Controllers\Admin\DoctorController::class, 'index'])->name('doctors.index');

    // Departments
    Route::get('/departments', [\App\Http\Controllers\Admin\DepartmentController::class, 'index'])->name('departments.index');

    // OPD Management
    Route::get('/opd', [\App\Http\Controllers\Admin\OpdController::class, 'index'])->name('opd.index');

    // IPD Management
    Route::get('/ipd', [\App\Http\Controllers\Admin\IpdController::class, 'index'])->name('ipd.index');

    // Radiology
    Route::get('/radiology', [\App\Http\Controllers\Admin\RadiologyController::class, 'index'])->name('radiology.index');

    // Nursing Staff
    Route::get('/nursing', [\App\Http\Controllers\Admin\NursingController::class, 'index'])->name('nursing.index');

    // Human Resources
    Route::get('/hr', [\App\Http\Controllers\Admin\HrController::class, 'index'])->name('hr.index');

    // Reports
    Route::get('/reports', [\App\Http\Controllers\Admin\ReportController::class, 'index'])->name('reports.index');

    // Inventory
    Route::get('/inventory', [\App\Http\Controllers\Admin\InventoryController::class, 'index'])->name('inventory.index');

    // Settings
    Route::get('/settings', [\App\Http\Controllers\Admin\SettingController::class, 'index'])->name('settings.index');

    // Support tickets admin
    Route::resource('support-tickets', SupportTicketController::class)->only(['index', 'show']);
    Route::post('support-tickets/{support_ticket}/reply', [SupportTicketController::class, 'reply'])->name('support-tickets.reply');

    // Appointments
    Route::resource('appointments', AppointmentController::class);
    Route::post('appointments/{appointment}/status', [AppointmentController::class, 'updateStatus'])->name('appointments.status');

    // Emergency
    Route::prefix('emergency')->name('emergency.')->group(function () {
        Route::get('/triage', [EmergencyController::class, 'index'])->name('triage');
        Route::post('/admit', [EmergencyController::class, 'store'])->name('store');
        Route::post('/{case}/discharge', [EmergencyController::class, 'discharge'])->name('discharge');
        Route::post('/beds', [EmergencyController::class, 'storeBed'])->name('beds.store');
        Route::delete('/beds/{bed}', [EmergencyController::class, 'destroyBed'])->name('beds.destroy');
    });

    // Lab
    Route::prefix('lab')->name('lab.')->group(function () {
        Route::get('/', [LabController::class, 'index'])->name('index');
        Route::get('/create', [LabController::class, 'create'])->name('create');
        Route::post('/', [LabController::class, 'store'])->name('store');
        Route::get('/{report}/edit', [LabController::class, 'edit'])->name('edit');
        Route::put('/{report}', [LabController::class, 'update'])->name('update');
        Route::get('/{report}/pdf', [LabController::class, 'downloadPDF'])->name('pdf');
    });

    // Pharmacy
    Route::prefix('pharmacy')->name('pharmacy.')->group(function () {
        Route::get('/', [PharmacyController::class, 'index'])->name('index');
        Route::post('/medicine', [PharmacyController::class, 'storeMedicine'])->name('store-medicine');
        Route::post('/medicine/{medicine}/restock', [PharmacyController::class, 'restock'])->name('restock');
        
        Route::get('/prescription/create', [PharmacyController::class, 'createPrescription'])->name('create-prescription');
        Route::post('/prescription', [PharmacyController::class, 'storePrescription'])->name('store-prescription');
        Route::post('/prescription/{prescription}/dispense', [PharmacyController::class, 'dispense'])->name('dispense');
    });

    // Billing
    Route::prefix('billing')->name('billing.')->group(function () {
        Route::get('/', [BillingController::class, 'index'])->name('index');
        Route::get('/create', [BillingController::class, 'create'])->name('create');
        Route::post('/', [BillingController::class, 'store'])->name('store');
        Route::get('/{invoice}', [BillingController::class, 'show'])->name('show');
        Route::post('/{invoice}/payment', [BillingController::class, 'addPayment'])->name('payment');
        Route::get('/{invoice}/pdf', [BillingController::class, 'downloadPDF'])->name('pdf');
    });

    // AI
    Route::prefix('ai')->name('ai.')->group(function () {
        Route::get('/symptom-checker', [AiController::class, 'index'])->name('checker');
        Route::post('/diagnose', [AiController::class, 'diagnose'])->name('diagnose');
    });
});