<?php
// app/Services/LabService.php
namespace App\Services;

class LabService
{
    /**
     * Analyze results and determine if they are abnormal.
     */
    public function analyzeResults(string $testName, array $results): bool
    {
        $isAbnormal = false;

        // Example Logic for CBC (Complete Blood Count)
        if ($testName === 'CBC') {
            // Check Hemoglobin (Normal: 12-16 g/dL)
            if (isset($results['hemoglobin'])) {
                $hgb = (float) $results['hemoglobin'];
                if ($hgb < 12 || $hgb > 16) $isAbnormal = true;
            }

            // Check WBC (Normal: 4.5-11.0 x10^9/L)
            if (isset($results['wbc'])) {
                $wbc = (float) $results['wbc'];
                if ($wbc < 4.5 || $wbc > 11.0) $isAbnormal = true;
            }
        }

        // Add logic for other tests here...

        return $isAbnormal;
    }
}