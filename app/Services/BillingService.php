<?php
// app/Services/BillingService.php
namespace App\Services;

use App\Models\Invoice;
use App\Models\Payment;
use Exception;

class BillingService
{
    /**
     * Create a new invoice with items.
     */
    public function createInvoice(array $data, array $items): Invoice
    {
        return \DB::transaction(function () use ($data, $items) {
            // 1. Create Invoice
            $invoice = Invoice::create([
                'patient_id' => $data['patient_id'],
                'invoice_number' => 'INV-' . now()->format('Ymd-His'), // Simple unique ID
                'sub_total' => 0, // Calculate below
                'discount' => $data['discount'] ?? 0,
                'tax' => $data['tax'] ?? 0,
                'total_amount' => 0,
                'due_date' => $data['due_date'] ?? now()->addDays(7),
                'notes' => $data['notes'] ?? null,
            ]);

            $subTotal = 0;

            // 2. Create Items
            foreach ($items as $item) {
                $itemSubTotal = $item['quantity'] * $item['unit_price'];
                $subTotal += $itemSubTotal;

                $invoice->items()->create([
                    'description' => $item['description'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'sub_total' => $itemSubTotal,
                ]);
            }

            // 3. Calculate Totals
            $netTotal = $subTotal - $invoice->discount + $invoice->tax;

            $invoice->update([
                'sub_total' => $subTotal,
                'total_amount' => $netTotal
            ]);

            return $invoice;
        });
    }

    /**
     * Record a payment and update invoice status.
     */
    public function recordPayment(Invoice $invoice, array $paymentData): Payment
    {
        return \DB::transaction(function () use ($invoice, $paymentData) {
            $amount = (float) $paymentData['amount'];

            if ($amount > $invoice->balance) {
                throw new Exception("Payment amount ({$amount}) exceeds due balance ({$invoice->balance}).");
            }

            // 1. Create Payment Record
            $payment = Payment::create([
                'invoice_id' => $invoice->id,
                'user_id' => auth()->id(),
                'amount' => $amount,
                'method' => $paymentData['method'],
                'transaction_id' => $paymentData['transaction_id'] ?? null,
                'notes' => $paymentData['notes'] ?? null,
            ]);

            // 2. Update Invoice Paid Amount
            $invoice->increment('paid_amount', $amount);

            // 3. Update Status Logic
            $currentPaid = $invoice->fresh()->paid_amount;
            $total = $invoice->total_amount;

            if ($currentPaid >= $total) {
                $invoice->update(['status' => 'paid']);
            } elseif ($currentPaid > 0) {
                $invoice->update(['status' => 'partial']);
            }

            return $payment;
        });
    }
}