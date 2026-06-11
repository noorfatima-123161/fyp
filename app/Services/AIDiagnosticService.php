<?php

namespace App\Services;

class AIDiagnosticService
{
    /**
     * Analyze symptoms and return a simulated AI diagnosis.
     */
    public function analyzeSymptoms(string $symptoms): array
    {
        // Mocking a delay to simulate AI processing time
        sleep(2);

        $symptomsLower = strtolower($symptoms);

        // Simple mock rule engine
        if (str_contains($symptomsLower, 'fever') && str_contains($symptomsLower, 'cough')) {
            $diagnosis = "Potential viral infection (e.g., Flu or COVID-19). Recommended to rest, hydrate, and monitor temperature.";
            $urgency = "Moderate";
        } elseif (str_contains($symptomsLower, 'chest pain') || str_contains($symptomsLower, 'shortness of breath')) {
            $diagnosis = "CRITICAL: Potential cardiovascular or severe respiratory issue. Please seek emergency medical care immediately.";
            $urgency = "High";
        } elseif (str_contains($symptomsLower, 'headache') || str_contains($symptomsLower, 'migraine')) {
            $diagnosis = "Possible tension headache or migraine. Consider resting in a dark, quiet room and staying hydrated.";
            $urgency = "Low";
        } else {
            $diagnosis = "Symptoms are non-specific. Please consult with a doctor for a professional medical evaluation.";
            $urgency = "Low";
        }

        return [
            'diagnosis' => $diagnosis,
            'urgency' => $urgency,
            'disclaimer' => 'This is an AI-generated preliminary assessment and does NOT replace professional medical advice.'
        ];
    }
}
