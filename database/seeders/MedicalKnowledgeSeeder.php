<?php
// database/seeders/MedicalKnowledgeSeeder.php
namespace Database\Seeders;

use App\Models\Disease;
use App\Models\Symptom;
use Illuminate\Database\Seeder;

class MedicalKnowledgeSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Create Symptoms
        $symptoms = [
            'Chest Pain' => true, // Critical
            'Shortness of Breath' => true,
            'Fainting' => true,
            'Bleeding' => true,
            'Fever' => false,
            'Cough' => false,
            'Headache' => false,
            'Nausea' => false,
            'Broken Bone' => true,
        ];

        $symptomModels = [];
        foreach ($symptoms as $name => $isCritical) {
            $symptomModels[$name] = Symptom::create(['name' => $name, 'is_critical' => $isCritical]);
        }

        // 2. Create Diseases and Link Symptoms

        // Heart Attack
        $heartAttack = Disease::create([
            'name' => 'Myocardial Infarction (Heart Attack)',
            'severity' => 'critical',
            'department_id' => 1, // Assuming 1 is Emergency
            'recommended_action' => 'Call Emergency Services (911) immediately. Do not drive yourself.'
        ]);
        $heartAttack->symptoms()->attach([
            $symptomModels['Chest Pain']->id,
            $symptomModels['Shortness of Breath']->id,
            $symptomModels['Nausea']->id,
        ]);

        // Flu
        $flu = Disease::create([
            'name' => 'Influenza (Flu)',
            'severity' => 'medium',
            'department_id' => 2, // General Medicine
            'recommended_action' => 'Rest, fluids, and monitor temperature. See a doctor if fever persists.'
        ]);
        $flu->symptoms()->attach([
            $symptomModels['Fever']->id,
            $symptomModels['Cough']->id,
            $symptomModels['Headache']->id,
            $symptomModels['Nausea']->id,
        ]);

        // Fracture
        $fracture = Disease::create([
            'name' => 'Bone Fracture',
            'severity' => 'high',
            'department_id' => 3, // Orthopedics
            'recommended_action' => 'Immobilize the area and proceed to Radiology/Orthopedics.'
        ]);
        $fracture->symptoms()->attach([
            $symptomModels['Broken Bone']->id,
            $symptomModels['Bleeding']->id, // Sometimes associated
        ]);
    }
}