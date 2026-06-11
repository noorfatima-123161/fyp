<?php
// app/Observers/PatientObserver.php
namespace App\Observers;

use App\Models\ActivityLog;
use App\Models\Patient;
use Illuminate\Support\Facades\Auth;

class PatientObserver
{
    public function created(Patient $patient): void
    {
        ActivityLog::create([
            'user_id' => Auth::id() ?? $patient->user_id,
            'action' => 'created_patient',
            'description' => "Registered new patient: {$patient->user->name}",
            'ip_address' => request()->ip(),
        ]);
    }

    public function updated(Patient $patient): void
    {
        // Only log if something actually changed (excluding timestamps)
        if ($patient->wasChanged()) {
            ActivityLog::create([
                'user_id' => Auth::id() ?? $patient->user_id,
                'action' => 'updated_patient',
                'description' => "Updated profile for patient: {$patient->user->name}",
                'ip_address' => request()->ip(),
            ]);
        }
    }

    public function deleted(Patient $patient): void
    {
        ActivityLog::create([
            'user_id' => Auth::id() ?? $patient->user_id,
            'action' => 'deleted_patient',
            'description' => "Deleted patient record: {$patient->user->name}",
            'ip_address' => request()->ip(),
        ]);
    }
}