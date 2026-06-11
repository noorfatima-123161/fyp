<?php
// app/Services/VitalService.php
namespace App\Services;

class VitalService
{
    /**
     * Calculate Risk Score based on input vitals.
     * Returns array: ['score' => int, 'status' => string, 'alerts' => array]
     */
    public function calculateRisk(array $vitals): array
    {
        $score = 0;
        $alerts = [];

        // 1. Blood Pressure Check
        // Normal: Systolic < 120, Diastolic < 80
        if ($vitals['bp_systolic'] > 140) {
            $score += 2;
            $alerts[] = "High Systolic BP";
        }
        if ($vitals['bp_systolic'] > 180) {
            $score += 5; // Critical Hypertension
            $alerts[] = "CRITICAL: Hypertensive Crisis";
        }
        if ($vitals['bp_diastolic'] > 90) {
            $score += 2;
            $alerts[] = "High Diastolic BP";
        }

        // 2. Heart Rate Check
        // Normal: 60-100 BPM
        if ($vitals['heart_rate'] < 50 || $vitals['heart_rate'] > 100) {
            $score += 2;
            $alerts[] = "Abnormal Heart Rate";
        }
        if ($vitals['heart_rate'] > 120) {
            $score += 3;
            $alerts[] = "Tachycardia";
        }

        // 3. Oxygen Saturation Check
        // Normal: >= 95%
        if ($vitals['oxygen_saturation'] < 95) {
            $score += 2;
            $alerts[] = "Low Oxygen";
        }
        if ($vitals['oxygen_saturation'] < 90) {
            $score += 10; // CRITICAL
            $alerts[] = "CRITICAL: Hypoxia";
        }

        // 4. Temperature Check
        // Normal: 36.1 - 37.2
        if ($vitals['temperature'] > 38.0) {
            $score += 2;
            $alerts[] = "Fever";
        }
        if ($vitals['temperature'] > 39.0) {
            $score += 3;
            $alerts[] = "High Fever";
        }

        // 5. Blood Sugar Check
        // Normal (Fasting): 70-100
        if ($vitals['blood_sugar'] > 140) {
            $score += 1;
            $alerts[] = "High Blood Sugar";
        }
        if ($vitals['blood_sugar'] > 250) {
            $score += 4;
            $alerts[] = "Hyperglycemia Risk";
        }

        // Determine Status
        $status = 'stable';
        if ($score >= 7) {
            $status = 'critical';
        } elseif ($score >= 3) {
            $status = 'warning';
        }

        return [
            'score' => $score,
            'status' => $status,
            'alerts' => $alerts
        ];
    }
}