<?php
// app/Services/AppointmentService.php
namespace App\Services;

use App\Models\Appointment;
use App\Models\Schedule;
use Carbon\Carbon;
use Exception;

class AppointmentService
{
    /**
     * Check availability and book appointment.
     */
    public function bookAppointment(array $data): Appointment
    {
        $date = Carbon::parse($data['appointment_date']);
        $time = $data['appointment_time'];
        $doctorId = $data['doctor_id'];

        // 1. Check Doctor Schedule (Is the doctor working this day?)
        $dayName = $date->format('l'); // e.g., "Monday"
        $schedule = Schedule::where('doctor_id', $doctorId)
                            ->where('day_of_week', $dayName)
                            ->where('is_available', true)
                            ->first();

        if (!$schedule) {
            throw new Exception("Doctor is not available on {$dayName}.");
        }

        // 2. Check Time Range (Is the time within shift?)
        if ($time < $schedule->start_time || $time > $schedule->end_time) {
            throw new Exception("Time is outside doctor's working hours ({$schedule->start_time} - {$schedule->end_time}).");
        }

        // 3. Check for Conflicts (Is someone else booked at this exact time?)
        $conflict = Appointment::where('doctor_id', $doctorId)
                               ->where('appointment_date', $date)
                               ->where('appointment_time', $time)
                               ->where('status', '!=', 'cancelled')
                               ->exists();

        if ($conflict) {
            throw new Exception("This time slot is already booked.");
        }

        // 4. Calculate Queue Number
        // Count all non-cancelled appointments for this doctor on this day
        $lastQueue = Appointment::where('doctor_id', $doctorId)
                                ->where('appointment_date', $date)
                                ->where('status', '!=', 'cancelled')
                                ->max('queue_number');
        
        $queueNumber = $lastQueue ? $lastQueue + 1 : 1;

        // 5. Create Appointment
        $appointment = Appointment::create([
            'patient_id' => $data['patient_id'],
            'doctor_id' => $doctorId,
            'appointment_date' => $date,
            'appointment_time' => $time,
            'reason' => $data['reason'] ?? null,
            'queue_number' => $queueNumber,
            'status' => 'scheduled'
        ]);

        return $appointment;
    }
}