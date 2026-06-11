<?php
// app/Models/Bed.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bed extends Model
{
    protected $fillable = ['bed_number', 'ward_type', 'status'];

    // Relationship: A bed can hold one emergency case (or admission)
    public function emergencyCase()
    {
        return $this->hasOne(EmergencyCase::class);
    }
}