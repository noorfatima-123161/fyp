<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TelemedicineSession;
use App\Models\Appointment;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class TelemedicineController extends Controller
{
    public function generateRoom(Request $request)
    {
        $request->validate([
            'appointment_id' => 'required|exists:appointments,id'
        ]);

        $appointment = Appointment::findOrFail($request->appointment_id);

        // Security check
        $user = Auth::user();
        if ($user->hasRole('Patient') && $appointment->patient_id != $user->patient->id) {
            abort(403);
        }
        if ($user->hasRole('Doctor') && $appointment->doctor_id != $user->id) {
            abort(403);
        }

        // Generate a unique, secure meeting string for Jitsi
        $meetingLink = 'HMS-Telemed-' . Str::random(16);

        $session = TelemedicineSession::firstOrCreate(
            ['appointment_id' => $appointment->id],
            [
                'meeting_link' => $meetingLink,
                'status' => 'active',
                'started_at' => now()
            ]
        );

        return redirect()->route('telemedicine.room', $session->id);
    }

    public function room(TelemedicineSession $session)
    {
        $user = Auth::user();
        $appointment = $session->appointment;

        // Security check
        if ($user->hasRole('Patient') && $appointment->patient_id != $user->patient->id) {
            abort(403);
        }
        if ($user->hasRole('Doctor') && $appointment->doctor_id != $user->id) {
            abort(403);
        }

        return view('shared.telemedicine.room', compact('session', 'appointment'));
    }
}
