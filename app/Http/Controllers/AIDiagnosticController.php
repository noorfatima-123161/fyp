<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\AIDiagnosticService;
use App\Models\DiagnosticLog;
use Illuminate\Support\Facades\Auth;

class AIDiagnosticController extends Controller
{
    public function index()
    {
        // View for patients to submit symptoms
        $logs = DiagnosticLog::where('patient_id', Auth::user()->patient->id ?? 0)
            ->orderBy('created_at', 'desc')
            ->get();
            
        return view('patient.diagnostics.index', compact('logs'));
    }

    public function analyze(Request $request, AIDiagnosticService $aiService)
    {
        $request->validate([
            'symptoms' => 'required|string|max:1000',
        ]);

        $patient = Auth::user()->patient;

        if (!$patient) {
            return redirect()->back()->with('error', 'Only patients can use the AI Diagnostic tool directly.');
        }

        // Call our Mock AI Service
        $result = $aiService->analyzeSymptoms($request->symptoms);

        // Save to Database
        $log = DiagnosticLog::create([
            'patient_id' => $patient->id,
            'symptoms' => $request->symptoms,
            'ai_result' => json_encode($result),
            'status' => 'pending'
        ]);

        return redirect()->back()->with('success', 'Symptoms analyzed successfully!')->with('latest_result', $log);
    }
}
