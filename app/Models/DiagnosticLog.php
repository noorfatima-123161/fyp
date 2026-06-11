<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DiagnosticLog extends Model
{
    protected $fillable = ['patient_id', 'symptoms', 'ai_result', 'status'];

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }
}

