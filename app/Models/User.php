<?php

// app/Models/User.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles; // 1. Import Trait

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles; // 2. Use Trait

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'cnic',
        'phone',
        'is_active',
        'last_login_at',
        'last_login_ip',
        'failed_login_attempts',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'last_login_at' => 'datetime',
        ];
    }

    // RELATIONSHIPS
    public function schedules()
{
    return $this->hasMany(Schedule::class, 'doctor_id');
}

public function doctorAppointments()
{
    return $this->hasMany(Appointment::class, 'doctor_id');
}

public function patientAppointments()
{
    return $this->hasMany(Appointment::class, 'patient_id'); // If the user is a patient
}
    // SECURITY: Check if user is active
    public function isActive(): bool
    {
        return $this->is_active;
    }
    // app/Models/User.php
public function patient()
{
    return $this->hasOne(Patient::class);
}
}