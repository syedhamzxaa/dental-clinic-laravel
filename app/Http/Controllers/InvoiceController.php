<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Invoice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InvoiceController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $query = Invoice::with(['appointment.patient', 'appointment.dentist.staff'])->latest();

        if ($user->isPatient()) {
            $query->whereHas('appointment', fn ($q) =>
                $q->where('Patient_ID', $user->patient->Patient_ID));
        }

        $invoices = $query->paginate(20);
        return view('invoices.index', compact('invoices'));
    }

    public function create(Request $request)
    {
        $appointment = null;
        if ($request->filled('appointment_id')) {
            $appointment = Appointment::with('patient', 'dentist.staff')
                ->findOrFail($request->appointment_id);
        }
        $completedWithoutInvoice = Appointment::where('Status', 'Completed')
            ->whereDoesntHave('invoice')
            ->with(['patient', 'dentist.staff'])
            ->get();

        return view('invoices.create', compact('appointment', 'completedWithoutInvoice'));
    }

    public function store(Request $request)
{
    // 1. Validate input
    $request->validate([
        'Appointment_ID' => ['required', 'exists:appointments,Appointment_ID', 'unique:invoices,Appointment_ID'],
        'Total_Amt'      => ['required', 'numeric', 'gt:0'],
        'Status'         => ['required', 'in:Unpaid,Paid,Partial'],
    ]);

    // 2. Business Logic Validation
    $appointment = Appointment::findOrFail($request->Appointment_ID);
    if ($appointment->Status !== 'Completed') {
        return back()->withInput()
            ->with('error', 'BR6 Violation: Invoice can only be created for a Completed appointment.');
    }

    // 3. Create the Invoice
    $invoice = Invoice::create([
        'Appointment_ID' => $request->Appointment_ID,
        'Total_Amt'      => $request->Total_Amt,
        'Status'         => $request->Status,
        // Ensure your Invoice model has these fields in $fillable
    ]);

    // 4. Redirect immediately. No need to fetch all invoices here.
    return redirect()->route('invoices.show', $invoice->Invoice_ID)
                     ->with('success', 'Invoice created successfully.');
}

   public function show(Invoice $invoice)
{
    $user = Auth::user();

    // 1. Safety Check: If invoice has no appointment, we shouldn't proceed
    if (!$invoice->appointment) {
        return back()->with('error', 'This invoice is not linked to any appointment.');
    }

    // 2. Authorization Check (now safe because we verified appointment exists)
    if ($user->isPatient() && $invoice->appointment->Patient_ID !== $user->patient->Patient_ID) {
        abort(403);
    }

    // 3. Eager load everything needed for the view
    $invoice->load([
        'appointment.patient', 
        'appointment.dentist.staff',
        'appointment.medicalRecord.treatmentPlans.procedures'
    ]);

    return view('invoices.show', compact('invoice'));
}

    public function update(Request $request, Invoice $invoice)
    {
        $request->validate(['Status' => ['required', 'in:Unpaid,Paid,Partial']]);
        $invoice->update(['Status' => $request->Status]);
        return back()->with('success', 'Invoice payment status updated.');
    }
}
