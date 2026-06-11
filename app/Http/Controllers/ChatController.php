<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\User;
use App\Models\Patient;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $isDoctor = $user->hasRole('Doctor');
        
        // Fetch conversations based on role
        if ($isDoctor) {
            $conversations = Conversation::with('patient.user', 'messages')->where('doctor_id', $user->id)->get();
            $availableContacts = \App\Models\Patient::with('user')->get(); // Doctors can message any patient
        } else {
            // Assume patient
            $patient = $user->patient;
            $conversations = $patient ? Conversation::with('doctor', 'messages')->where('patient_id', $patient->id)->get() : collect();
            $availableContacts = User::role('Doctor')->get(); // Patients can message any doctor
        }

        $activeConversation = null;
        if ($request->has('c')) {
            $activeConversation = Conversation::with('messages.sender')->find($request->c);
            
            // Mark messages as read
            if ($activeConversation) {
                $activeConversation->messages()->where('sender_id', '!=', $user->id)->update(['is_read' => true]);
            }
        }

        return view('shared.chat.index', compact('conversations', 'availableContacts', 'activeConversation', 'isDoctor'));
    }

    public function start(Request $request)
    {
        $user = Auth::user();
        $isDoctor = $user->hasRole('Doctor');

        $request->validate([
            'contact_id' => 'required|integer'
        ]);

        if ($isDoctor) {
            // Doctor is creating a conversation with a patient (contact_id may be patient ID or patient user ID)
            $doctorId = $user->id;
            // First, try to find a Patient record directly
            $patientRecord = \App\Models\Patient::find($request->contact_id);
            if (!$patientRecord) {
                // Fall back to treating contact_id as a User ID and locate associated Patient
                $patientUser = User::find($request->contact_id);
                if (!$patientUser) {
                    return back()->withErrors(['contact_id' => 'Selected patient does not exist.']);
                }
                $patientRecord = \App\Models\Patient::where('user_id', $patientUser->id)->first();
                if (!$patientRecord) {
                    return back()->withErrors(['contact_id' => 'Selected patient does not have an associated patient record.']);
                }
            }
            $patientId = $patientRecord->id;
        } else {
            // Patient is creating a conversation with a doctor (contact_id is the doctor's user ID)
            $patientId = $user->patient->id;
            $doctorId = $request->contact_id;
        }

        $conversation = Conversation::firstOrCreate([
            'doctor_id' => $doctorId,
            'patient_id' => $patientId
        ]);

        return redirect()->route('chat.index', ['c' => $conversation->id]);
    }

    public function sendMessage(Request $request, Conversation $conversation)
    {
        $request->validate([
            'message' => 'required|string|max:2000'
        ]);

        $message = $conversation->messages()->create([
            'sender_id' => Auth::id(),
            'message' => $request->message,
            'is_read' => false
        ]);

        if ($request->ajax()) {
            return response()->json($message->load('sender'));
        }

        return redirect()->back();
    }

    public function fetchMessages(Conversation $conversation)
    {
        // For simple AJAX polling
        $messages = $conversation->messages()->with('sender')->orderBy('created_at', 'asc')->get();
        return response()->json($messages);
    }
}
