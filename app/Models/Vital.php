<?php
// app/Models/Vital.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Vital extends Model
{
    protected $fillable = [
        'patient_id', 'visit_type', 'visit_id',
        'bp_systolic', 'bp_diastolic', 'heart_rate', 
        'oxygen_saturation', 'temperature', 'blood_sugar',
        'risk_score', 'status'
    ];

    protected $casts = [
        'recorded_at' => 'datetime',
    ];

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }
}