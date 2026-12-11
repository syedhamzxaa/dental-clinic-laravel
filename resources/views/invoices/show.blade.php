@extends('layouts.app')
@section('title', 'Invoice #' . $invoice->Invoice_ID)

@section('content')
<div class="page-header d-flex justify-content-between align-items-center">
    <h1><i class="bi bi-receipt me-2"></i>Invoice #{{ $invoice->Invoice_ID }}</h1>
    @if(auth()->check() && auth()->user()->isAdminStaff())
    <form method="POST" action="{{ route('invoices.update', $invoice) }}" class="d-flex gap-2 align-items-center">
        @csrf @method('PATCH')
        <select name="Status" class="form-select form-select-sm" style="width:auto">
            @foreach(\App\Models\Invoice::STATUSES as $s)
            <option value="{{ $s }}" {{ $invoice->Status === $s ? 'selected' : '' }}>{{ $s }}</option>
            @endforeach
        </select>
        <button class="btn btn-sm btn-primary">Update Status</button>
    </form>
    @endif
</div>

<div class="row g-4">
    <div class="col-md-5">
        <div class="card p-4">
            <div class="text-center mb-3">
                <i class="bi bi-hospital" style="font-size:2.5rem;color:#0d6efd"></i>
                <h5 class="fw-bold mt-1">Dental Clinic</h5>
                <p class="text-muted small">Group 9 — Appointment System</p>
            </div>
            <hr>
            <dl class="row small">
                <dt class="col-5 text-muted">Invoice #</dt>
                <dd class="col-7">{{ $invoice->Invoice_ID }}</dd>
                
                <dt class="col-5 text-muted">Date</dt>
                <dd class="col-7">{{ $invoice->created_at ? $invoice->created_at->format('d M Y') : 'N/A' }}</dd>
                
                <dt class="col-5 text-muted">Patient</dt>
                <dd class="col-7">
                    {{ ($invoice->appointment->patient->First_Name ?? '') . ' ' . ($invoice->appointment->patient->Last_Name ?? '') ?: 'N/A' }}
                </dd>
                
                <dt class="col-5 text-muted">Dentist</dt>
                <dd class="col-7">
                    {{ $invoice->appointment->dentist->staff ? 'Dr. ' . $invoice->appointment->dentist->staff->First_Name . ' ' . $invoice->appointment->dentist->staff->Last_Name : 'N/A' }}
                </dd>
                
                <dt class="col-5 text-muted">Visit Date</dt>
                <dd class="col-7">
                    @if($invoice->appointment && !empty($invoice->appointment->Appt_Date))
                        {{ \Carbon\Carbon::parse($invoice->appointment->Appt_Date)->format('d M Y') }}
                    @else
                        N/A
                    @endif
                </dd>
            </dl>
            <hr>
            <div class="d-flex justify-content-between align-items-center">
                <span class="fw-bold fs-5">Total</span>
                <span class="fw-bold fs-5 text-primary">PKR {{ number_format($invoice->Total_Amt, 2) }}</span>
            </div>
            <div class="text-center mt-3">
                <span class="badge fs-6 px-3 py-2 bg-{{ $invoice->Status=='Paid' ? 'success' : ($invoice->Status=='Partial' ? 'warning' : 'danger') }}">
                    {{ $invoice->Status }}
                </span>
            </div>
        </div>
    </div>
    
    @if($invoice->appointment?->medicalRecord?->treatmentPlans?->count())
    <div class="col-md-7">
        <div class="card">
            <div class="card-header"><i class="bi bi-list-check me-1"></i>Procedures Performed</div>
            <div class="table-responsive">
                <table class="table table-sm mb-0">
                    <thead><tr><th>Code</th><th>Procedure</th><th>Tooth</th><th class="text-end">Cost</th></tr></thead>
                    <tbody>
                    @php $total = 0 @endphp
                    @foreach($invoice->appointment->medicalRecord->treatmentPlans as $plan)
                        @foreach($plan->procedures as $proc)
                        <tr>
                            <td><code>{{ $proc->Procedure_Code }}</code></td>
                            <td>{{ $proc->Procedure_Name }}</td>
                            <td>{{ $proc->Tooth_Number ?? '—' }}</td>
                            <td class="text-end">PKR {{ number_format($proc->Cost, 2) }}</td>
                        </tr>
                        @php $total += $proc->Cost @endphp
                        @endforeach
                    @endforeach
                    </tbody>
                    <tfoot>
                        <tr class="table-light fw-bold">
                            <td colspan="3" class="text-end">Subtotal</td>
                            <td class="text-end">PKR {{ number_format($total, 2) }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection