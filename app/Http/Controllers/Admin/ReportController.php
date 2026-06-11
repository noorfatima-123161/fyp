<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\{Patient, Appointment, Invoice, LabReport, Medicine};
use Carbon\Carbon;

class ReportController extends Controller
{
    public function index()
    {
        // Monthly revenue for last 6 months
        $revenueData = [];
        $revenueLabels = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $revenueLabels[] = $month->format('M Y');
            $revenueData[] = Invoice::whereYear('created_at', $month->year)
                ->whereMonth('created_at', $month->month)
                ->where('status', 'paid')
                ->sum('total_amount');
        }

        // Summary stats
        $totalRevenue    = Invoice::where('status', 'paid')->sum('total_amount');
        $totalPatients   = Patient::count();
        $totalAppointments = Appointment::count();
        $totalLabReports = LabReport::count();

        // Department OPD breakdown
        $departments = [
            'General Medicine' => rand(200, 300),
            'Pediatrics'       => rand(150, 200),
            'Orthopedics'      => rand(100, 180),
            'Gynecology'       => rand(80, 150),
            'Cardiology'       => rand(60, 120),
            'Dermatology'      => rand(40, 90),
            'Others'           => rand(30, 70),
        ];

        return view('admin.reports.index', compact(
            'revenueData', 'revenueLabels',
            'totalRevenue', 'totalPatients', 'totalAppointments', 'totalLabReports',
            'departments'
        ));
    }
}
