<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'head_doctor_id',
        'status',
        'icon',
    ];

    public function headDoctor()
    {
        return $this->belongsTo(User::class, 'head_doctor_id');
    }
}
