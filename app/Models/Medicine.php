<?php
// app/Models/Medicine.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Medicine extends Model
{
    protected $fillable = ['name', 'generic_name', 'manufacturer', 'stock', 'reorder_level', 'price'];

    public function prescriptions(): BelongsToMany
    {
        return $this->belongsToMany(Prescription::class, 'prescription_items')
                    ->withPivot('dosage', 'quantity')
                    ->withTimestamps();
    }

    public function logs(): HasMany
    {
        return $this->hasMany(InventoryLog::class);
    }

    // Helper to check stock status
    public function isLowStock(): bool
    {
        return $this->stock <= $this->reorder_level;
    }
}