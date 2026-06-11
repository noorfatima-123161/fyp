<?php
// app/Providers/AppServiceProvider.php
namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Patient;
use App\Models\Payment;
use App\Observers\PatientObserver;
use App\Observers\PaymentObserver;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Register Observers
        Patient::observe(PatientObserver::class);
        Payment::observe(PaymentObserver::class);
        
        // You can register InvoiceObserver, AppointmentObserver here similarly
    }
}