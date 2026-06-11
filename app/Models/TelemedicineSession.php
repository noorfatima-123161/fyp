<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TelemedicineSession extends Model
{
    protected $fillable = ['appointment_id', 'meeting_link', 'status', 'started_at', 'ended_at'];

    protected function casts(): array
    {
        return [
            'started_at' => 'datetime',
            'ended_at' => 'datetime',
        ];
    }

    public function appointment()
    {
        return $this->belongsTo(Appointment::class);
    }
}
