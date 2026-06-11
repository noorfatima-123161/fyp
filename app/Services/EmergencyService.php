<?php
// app/Services/EmergencyService.php
namespace App\Services;

use App\Models\Bed;
use App\Models\EmergencyCase;
use App\Models\User;
use Exception;

class EmergencyService
{
    public function admitEmergency(array $data): EmergencyCase
    {
        $priority = $data['priority'];
        
        // 1. Determine Bed Requirements based on Priority
        $requiredWard = match($priority) {
            'P1' => 'ICU',
            'P2' => 'Emergency',
            'P3' => 'General', // P3 might go to OPD, but let's admit to General for this logic
            default => 'Emergency'
        };

        // 2. Find Available Bed in required ward
        $bed = Bed::where('ward_type', $requiredWard)
                   ->where('status', 'available')
                   ->first();

        // If no bed in the required ward, try any available bed across all wards
        if (!$bed) {
            $bed = Bed::where('status', 'available')->first();
        }

        // If still no bed, throw a descriptive exception
        if (!$bed) {
            throw new Exception("No available beds in the hospital. Please add a new bed or check bed status.");
        }

        // 3. Auto-Assign Doctor (Simplified: Find first available Doctor)
        // In a real app, check Shift/Schedule
        $doctor = User::role('Doctor')->first(); 
        
        // 4. Create Record inside Transaction
        return \DB::transaction(function () use ($data, $bed, $doctor) {
            
            // Create Emergency Case
            $case = EmergencyCase::create([
                'patient_id' => $data['patient_id'],
                'priority' => $data['priority'],
                'symptoms' => $data['symptoms'],
                'doctor_id' => $doctor->id ?? null,
                'bed_id' => $bed->id,
                'status' => 'admitted'
            ]);

            // Mark Bed as Occupied
            $bed->update(['status' => 'occupied']);

            return $case;
        });
    }

    public function dischargePatient(EmergencyCase $case)
    {
        return \DB::transaction(function () use ($case) {
            // Update Case
            $case->update(['status' => 'discharged']);

            // Free up the bed
            if ($case->bed) {
                $case->bed->update(['status' => 'available']);
            }
        });
    }
}