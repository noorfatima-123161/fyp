<?php

// app/Models/Patient.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Patient extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id', 'cnic', 'date_of_birth', 'gender', 'phone', 
        'address', 'blood_type', 'allergies', 'chronic_diseases',
        'emergency_contact_name', 'emergency_contact_phone'
    ];

    protected $casts = [
        'date_of_birth' => 'date',
    ];

    // RELATIONSHIP: Patient has one User (for login)
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
    
    // ACCESSOR: Get Age from DOB
    public function getAgeAttribute(): int
    {
        return $this->date_of_birth->age;
    }
    // app/Models/Patient.php
public function vitals()
{
    return $this->hasMany(Vital::class)->latest();
}
}