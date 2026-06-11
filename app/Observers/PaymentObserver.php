<?php
// app/Observers/PaymentObserver.php
namespace App\Observers;

use App\Models\ActivityLog;
use App\Models\Payment;
use Illuminate\Support\Facades\Auth;

class PaymentObserver
{
    public function created(Payment $payment): void
    {
        ActivityLog::create([
            'user_id' => Auth::id() ?? $payment->invoice->patient->user_id ?? 1,
            'action' => 'payment_received',
            'description' => "Received \${$payment->amount} via {$payment->method} for Invoice #{$payment->invoice->invoice_number}",
            'ip_address' => request()->ip(),
        ]);
    }
}