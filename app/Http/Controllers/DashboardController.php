<?php

// app/Http/Controllers/DashboardController.php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Patient;
use App\Models\Appointment;
use App\Models\Bed;
use App\Models\Invoice;
use App\Models\LabReport;
use App\Models\EmergencyCase;
use App\Models\Prescription;
use App\Models\SupportTicket;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function adminDashboard()
    {
        // KPIs
        $patientCount = Patient::count();
        $appointmentCount = Appointment::count();
        $ipdCount = Bed::where('status', 'occupied')->count();
        
        $todayRevenue = Invoice::whereDate('created_at', Carbon::today())
            ->where('status', 'paid')
            ->sum('total_amount');
            
        $labTestsCount = LabReport::count();

        // Chart Data: Appointments Overview (Last 7 Days)
        $labels = [];
        $appointmentsData = [];
        $newPatientsData = [];
        
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $labels[] = $date->format('D'); // Mon, Tue, etc.
            
            $appointmentsData[] = Appointment::whereDate('appointment_date', $date->format('Y-m-d'))->count();
            $newPatientsData[] = Patient::whereDate('created_at', $date->format('Y-m-d'))->count();
        }

        // Chart Data: Patient Distribution (Approximated)
        $distribution = [
            'OPD' => Appointment::whereDate('appointment_date', Carbon::today())->count() ?: 15, // Provide fallback data for chart visualization
            'IPD' => $ipdCount ?: 5,
            'Emergency' => EmergencyCase::whereDate('created_at', Carbon::today())->count() ?: 2,
            'Others' => 3
        ];

        // Tables
        $todayAppointments = Appointment::with(['patient.user', 'doctor'])
            ->whereDate('appointment_date', Carbon::today())
            ->latest()
            ->take(5)
            ->get();
            
        $recentTransactions = Invoice::with(['patient.user'])
            ->latest()
            ->take(5)
            ->get();

        // Department-wise OPD (Mocked as Departments aren't in standard models)
        $departments = [
            'General Medicine' => 245,
            'Pediatrics' => 180,
            'Orthopedics' => 150,
            'Gynecology' => 120,
            'Cardiology' => 90,
        ];

        // Support Tickets
        $openTicketsCount = SupportTicket::where('status', 'open')->count();
        $recentTickets = SupportTicket::orderBy('created_at', 'desc')->take(5)->get();

        return view('dashboard.admin', compact(
            'patientCount', 'appointmentCount', 'ipdCount', 'todayRevenue', 'labTestsCount',
            'labels', 'appointmentsData', 'newPatientsData', 'distribution',
            'todayAppointments', 'recentTransactions', 'departments',
            'openTicketsCount', 'recentTickets'
        ));
    }

    public function doctorDashboard()
    {
        $user = Auth::user();
        
        // KPIs
        $todayAppointmentsCount = Appointment::where('doctor_id', $user->id)
            ->whereDate('appointment_date', Carbon::today())
            ->count();
            
        $patientsTodayCount = Appointment::where('doctor_id', $user->id)
            ->whereDate('appointment_date', Carbon::today())
            ->distinct('patient_id')
            ->count('patient_id');
            
        $pendingReportsCount = LabReport::where('status', 'pending')->count();
        $prescriptionsCount = Prescription::where('doctor_id', $user->id)->count();

        // Today's Schedule
        $todaysSchedule = Appointment::with('patient.user')
            ->where('doctor_id', $user->id)
            ->whereDate('appointment_date', Carbon::today())
            ->orderBy('appointment_time')
            ->take(5)
            ->get();

        // Recent Patients
        $recentPatients = Appointment::with('patient.user')
            ->where('doctor_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        // Recent Prescriptions
        $recentPrescriptions = Prescription::with('patient.user')
            ->where('doctor_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        // Patient Overview (Mocked logic)
        $distribution = [
            'OPD' => 812,
            'IPD' => 249,
            'Emergency' => 125,
            'Others' => 62
        ];
        $totalPatients = array_sum($distribution);

        // Messages
        $messages = [
            ['sender' => 'Admin', 'time' => '10:30 AM', 'text' => 'System maintenance on 26 May 2024 from 2:00 AM to 4:00 AM.']
        ];

        return view('dashboard.doctor', compact(
            'todayAppointmentsCount', 'patientsTodayCount', 'pendingReportsCount', 'prescriptionsCount',
            'todaysSchedule', 'recentPatients', 'recentPrescriptions', 'distribution', 'totalPatients', 'messages'
        ));
    }

    public function patientDashboard()
    {
        $user = Auth::user();
        $patientModel = Patient::where('user_id', $user->id)->first();
        $patientId = $patientModel ? $patientModel->id : 0;

        // KPIs
        $upcomingAppointmentsCount = Appointment::where('patient_id', $patientId)
            ->where('appointment_date', '>=', Carbon::today())
            ->count();
            
        $medicalRecordsCount = LabReport::where('patient_id', $patientId)->count();
        $prescriptionsCount = Prescription::where('patient_id', $patientId)->count();
        
        $totalBills = Invoice::where('patient_id', $patientId)->sum('total_amount');
        $paidAmount = Invoice::where('patient_id', $patientId)->sum('paid_amount');
        $outstandingBills = $totalBills - $paidAmount;

        // Upcoming Appointments
        $upcomingAppointments = Appointment::with('doctor')
            ->where('patient_id', $patientId)
            ->where('appointment_date', '>=', Carbon::today())
            ->orderBy('appointment_date')
            ->orderBy('appointment_time')
            ->take(2)
            ->get();

        // Recent Prescriptions
        $recentPrescriptions = Prescription::with('doctor')
            ->where('patient_id', $patientId)
            ->orderBy('created_at', 'desc')
            ->take(3)
            ->get();

        // Recent Lab Reports
        $recentLabReports = LabReport::where('patient_id', $patientId)
            ->orderBy('created_at', 'desc')
            ->take(3)
            ->get();

        // Health Summary
        $healthSummary = [
            'Blood Group' => $patientModel->blood_type ?? 'B+',
            'Height' => '175 cm',
            'Weight' => '72 kg',
            'Allergies' => $patientModel->allergies ?? 'Penicillin',
            'Chronic Conditions' => $patientModel->chronic_diseases ?? 'None'
        ];

        // Messages
        $messages = [
            ['sender' => 'Hospital Admin', 'time' => '09:15 AM', 'text' => 'Health camp on 01 June 2024. Free check-up for all patients.', 'date' => 'Today'],
            ['sender' => 'Dr. Amit Verma', 'time' => '10:30 AM', 'text' => 'Don\'t forget your appointment on 28 May 2024 at 10:30 AM.', 'date' => 'Yesterday']
        ];

        return view('dashboard.patient', compact(
            'patientModel', 'upcomingAppointmentsCount', 'medicalRecordsCount', 'prescriptionsCount', 'outstandingBills',
            'upcomingAppointments', 'recentPrescriptions', 'recentLabReports', 'healthSummary', 'totalBills', 'paidAmount', 'messages'
        ));
    }
}
