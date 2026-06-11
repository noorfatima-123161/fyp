<?php
// app/Http/Controllers/Admin/BillingController.php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Patient;
use App\Services\BillingService;
use Illuminate\Http\Request;
use PDF;

class BillingController extends Controller
{
    protected $billingService;

    public function __construct(BillingService $billingService)
    {
        $this->billingService = $billingService;
    }

    public function index()
    {
        $user = auth()->user();
        $query = Invoice::with('patient.user')->latest();
        
        if ($user->hasRole('Patient')) {
            $patient = $user->patient;
            $patientId = $patient ? $patient->id : 0;
            $query->where('patient_id', $patientId);
        }
        
        $invoices = $query->get();
        return view('admin.billing.index', compact('invoices'));
    }

    public function create()
    {
        $patients = Patient::with('user')->get();
        return view('admin.billing.create', compact('patients'));
    }

    public function store(Request $request)
    {
        $invoiceData = $request->only(['patient_id', 'discount', 'tax', 'due_date', 'notes']);
        
        // Parse items from array input
        $items = [];
        if ($request->has('items')) {
            foreach ($request->items as $item) {
                if (!empty($item['description'])) {
                    $items[] = [
                        'description' => $item['description'],
                        'quantity' => $item['quantity'] ?? 1,
                        'unit_price' => $item['unit_price'],
                    ];
                }
            }
        }

        if (empty($items)) {
            return back()->with('error', 'At least one item is required.');
        }

        $invoice = $this->billingService->createInvoice($invoiceData, $items);
        return redirect()->route('admin.billing.show', $invoice)->with('success', 'Invoice Created.');
    }

    public function show(Invoice $invoice)
    {
        $user = auth()->user();
        if ($user->hasRole('Patient')) {
            $patient = $user->patient;
            $patientId = $patient ? $patient->id : 0;
            if ($invoice->patient_id != $patientId) {
                abort(403, 'Unauthorized Action.');
            }
        }

        $invoice->load(['items', 'payments.user', 'patient.user']);
        return view('admin.billing.show', compact('invoice'));
    }

    public function addPayment(Request $request, Invoice $invoice)
    {
        $request->validate(['amount' => 'required|numeric|min:1', 'method' => 'required']);
        
        try {
            $this->billingService->recordPayment($invoice, $request->all());
            return back()->with('success', 'Payment recorded successfully.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function downloadPDF(Invoice $invoice)
    {
        $user = auth()->user();
        if ($user->hasRole('Patient')) {
            $patient = $user->patient;
            $patientId = $patient ? $patient->id : 0;
            if ($invoice->patient_id != $patientId) {
                abort(403, 'Unauthorized Action.');
            }
        }

        $invoice->load('items', 'patient.user');
        $data = ['invoice' => $invoice];
        $pdf = PDF::loadView('admin.billing.pdf_template', $data);
        return $pdf->download("Invoice_{$invoice->invoice_number}.pdf");
    }
}