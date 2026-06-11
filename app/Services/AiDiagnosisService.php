<?php
// app/Services/AiDiagnosisService.php
namespace App\Services;

use App\Models\Disease;
use App\Models\Symptom;

class AiDiagnosisService
{
    public function analyze(string $userInput): array
    {
        // 1. Simple Tokenizer (Split string into words)
        $inputWords = array_map('strtolower', explode(' ', $userInput));

        // 2. Find matching symptoms in DB
        // We look for symptoms where the name is contained in the input or vice versa
        $matchedSymptoms = Symptom::where(function ($query) use ($inputWords) {
            foreach ($inputWords as $word) {
                $query->orWhere('name', 'like', "%{$word}%");
            }
        })->get();

        if ($matchedSymptoms->isEmpty()) {
            return [
                'found' => false,
                'message' => 'I could not identify specific symptoms. Please consult a General Physician.',
                'severity' => 'unknown'
            ];
        }

        // 3. Check for Critical Flags immediately
        $hasCriticalSymptom = $matchedSymptoms->contains('is_critical', true);

        // 4. Find Diseases that have these symptoms
        // We load all diseases that have ANY of the matched symptoms
        $potentialDiseases = Disease::whereHas('symptoms', function ($q) use ($matchedSymptoms) {
            $q->whereIn('symptoms.id', $matchedSymptoms->pluck('id'));
        })->with('symptoms')->get();

        // 5. Rank Diseases (Scoring Algorithm)
        $rankedDiseases = $potentialDiseases->map(function ($disease) use ($matchedSymptoms) {
            $diseaseSymptomIds = $disease->symptoms->pluck('id')->toArray();
            $matchedCount = $matchedSymptoms->whereIn('id', $diseaseSymptomIds)->count();
            
            // Score = (Matches / Total Symptoms for that Disease) * 100
            // (This is a simple Jaccard Index concept)
            $score = ($matchedCount / count($diseaseSymptomIds)) * 100;

            return [
                'disease' => $disease,
                'score' => round($score, 2),
                'matches' => $matchedCount
            ];
        })->sortByDesc('score'); // Highest score first

        $topMatch = $rankedDiseases->first();

        // 6. Final Logic Determination
        $severity = 'low';
        if ($hasCriticalSymptom || ($topMatch && $topMatch['disease']->severity === 'critical')) {
            $severity = 'critical';
        } elseif ($topMatch && $topMatch['disease']->severity === 'high') {
            $severity = 'high';
        }

        return [
            'found' => true,
            'severity' => $severity,
            'matched_symptoms' => $matchedSymptoms,
            'recommendations' => $rankedDiseases->take(3), // Return top 3
            'primary_diagnosis' => $topMatch
        ];
    }
}