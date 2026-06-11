<?php
// app/Models/EmergencyCase.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EmergencyCase extends Model
{
    protected $fillable = [
        'patient_id', 'priority', 'symptoms', 'doctor_id', 'bed_id', 'status'
    ];

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'doctor_id');
    }

    public function bed(): BelongsTo
    {
        return $this->belongsTo(Bed::class);
    }
    
    // Accessor for Priority Color (Frontend helper)
    public function getPriorityColorAttribute(): string
    {
        return match($this->priority) {
            'P1' => 'red',
            'P2' => 'orange',
            'P3' => 'yellow',
            default => 'gray'
        };
    }
}