<?php
// app/Models/LabReport.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LabReport extends Model
{
    protected $fillable = [
        'patient_id', 'doctor_id', 'test_name', 'status', 
        'result_data', 'is_abnormal', 'notes'
    ];

    protected $casts = [
        'result_data' => 'array', // Cast JSON to array automatically
    ];

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'doctor_id');
    }
}
