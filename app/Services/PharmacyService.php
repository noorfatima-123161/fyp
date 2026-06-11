<?php
// app/Services/PharmacyService.php
namespace App\Services;

use App\Models\Medicine;
use App\Models\Prescription;
use App\Models\InventoryLog;
use Exception;

class PharmacyService
{
    public function dispensePrescription(Prescription $prescription): void
    {
        if ($prescription->status === 'dispensed') {
            throw new Exception('Prescription already dispensed.');
        }

        \DB::transaction(function () use ($prescription) {
            foreach ($prescription->medicines as $medicine) {
                $pivot = $medicine->pivot;
                $requiredQty = $pivot->quantity;

                // 1. Check Stock
                if ($medicine->stock < $requiredQty) {
                    throw new Exception("Insufficient stock for {$medicine->name}. Available: {$medicine->stock}, Required: {$requiredQty}");
                }

                // 2. Deduct Stock
                $medicine->decrement('stock', $requiredQty);

                // 3. Log Transaction
                InventoryLog::create([
                    'medicine_id' => $medicine->id,
                    'user_id' => auth()->id(),
                    'type' => 'sale',
                    'quantity' => $requiredQty,
                    'reason' => "Prescription #{$prescription->id} for Patient #{$prescription->patient_id}"
                ]);
            }

            // 4. Mark Prescription Dispensed
            $prescription->update(['status' => 'dispensed']);
        });
    }
}