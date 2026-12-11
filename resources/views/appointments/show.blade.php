@extends('layouts.app')
@section('title','Appointment #{{ $appointment->Appointment_ID }}')
@section('content')
<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h1><i class="bi bi-calendar-event me-2"></i>Appointment #{{ $appointment->Appointment_ID }}</h1>
        <p class="text-muted">{{ $appointment->Appt_Date->format('l, d M Y') }} &bull; {{ $appointment->Start_Time }}–{{ $appointment->End_Time }}</p>
    </div>
    @php $colors=['Scheduled'=>'#0d6efd','Confirmed'=>'#6f42c1','Completed'=>'#198754','Cancelled'=>'#dc3545']; @endphp
    <span class="badge fs-6 px-3 py-2" style="background:{{ $colors[$appointment->Status]??'#6c757d' }}">{{ $appointment->Status }}</span>
</div>

<div class="row g-4">
    <div class="col-md-4">
        <div class="card p-3 mb-3">
            <h6 class="fw-bold border-bottom pb-2">Details</h6>
            <dl class="row small mb-0">
                <dt class="col-5 text-muted">Patient</dt>
                <dd class="col-7">{{ $appointment->patient->First_Name }} {{ $appointment->patient->Last_Name }}</dd>
                <dt class="col-5 text-muted">Dentist</dt>
                <dd class="col-7">Dr. {{ $appointment->dentist->staff->First_Name }} {{ $appointment->dentist->staff->Last_Name }}</dd>
                <dt class="col-5 text-muted">Specialization</dt>
                <dd class="col-7">{{ $appointment->dentist->Specialization }}</dd>
                <dt class="col-5 text-muted">Date</dt>
                <dd class="col-7">{{ $appointment->Appt_Date->format('d M Y') }}</dd>
                <dt class="col-5 text-muted">Time</dt>
                <dd class="col-7">{{ $appointment->Start_Time }} – {{ $appointment->End_Time }}</dd>
                @if($appointment->Notes)
                <dt class="col-5 text-muted">Notes</dt>
                <dd class="col-7">{{ $appointment->Notes }}</dd>
                @endif
            </dl>
        </div>

        {{-- Status Transition Panel (BR15) --}}
        @if(auth()->user()->isStaff())
        @php $nextStatuses = \App\Models\Appointment::TRANSITIONS[$appointment->Status] ?? []; @endphp
        @if(count($nextStatuses))
        <div class="card p-3 mb-3">
            <h6 class="fw-bold border-bottom pb-2">Update Status (BR15)</h6>
            <form method="POST" action="{{ route('appointments.updateStatus',$appointment) }}">@csrf
                <div class="d-grid gap-2">
                    @foreach($nextStatuses as $ns)
                    <button type="submit" name="Status" value="{{ $ns }}"
                        class="btn btn-sm btn-outline-{{ $ns=='Completed'?'success':($ns=='Cancelled'?'danger':($ns=='Confirmed'?'secondary':'primary')) }}"
                        onclick="return confirm('Move to {{ $ns }}?')">
                        → {{ $ns }}
                    </button>
                    @endforeach
                </div>
            </form>
        </div>
        @endif
        @endif

        {{-- Patient cancel --}}
        @if(auth()->user()->isPatient() && in_array($appointment->Status,['Scheduled','Confirmed']))
        <form method="POST" action="{{ route('appointments.cancel',$appointment) }}">@csrf
            <button class="btn btn-outline-danger w-100" onclick="return confirm('Cancel this appointment?')">
                <i class="bi bi-x-circle me-1"></i>Cancel Appointment
            </button>
        </form>
        @endif

        {{-- Invoice --}}
        @if($appointment->invoice)
        <div class="card p-3 mt-3">
            <h6 class="fw-bold border-bottom pb-2">Invoice</h6>
            <dl class="row small mb-0">
                <dt class="col-5 text-muted">Invoice #</dt><dd class="col-7">{{ $appointment->invoice->Invoice_ID }}</dd>
                <dt class="col-5 text-muted">Amount</dt><dd class="col-7">PKR {{ number_format($appointment->invoice->Total_Amt,2) }}</dd>
                <dt class="col-5 text-muted">Status</dt>
                <dd class="col-7"><span class="badge bg-{{ $appointment->invoice->Status=='Paid'?'success':($appointment->invoice->Status=='Partial'?'warning':'danger') }}">{{ $appointment->invoice->Status }}</span></dd>
            </dl>
            <a href="{{ route('invoices.show',$appointment->invoice) }}" class="btn btn-sm btn-outline-primary mt-2">View Invoice</a>
        </div>
        @elseif(auth()->user()->isAdminStaff() && $appointment->Status==='Completed')
        <a href="{{ route('invoices.create') }}?appointment_id={{ $appointment->Appointment_ID }}" class="btn btn-outline-success btn-sm mt-2 w-100">
            <i class="bi bi-receipt me-1"></i>Create Invoice
        </a>
        @endif
    </div>

    <div class="col-md-8">
        {{-- Reminders --}}
        @if(auth()->user()->isStaff())
        <div class="card mb-3">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-bell me-1"></i>Reminders</span>
                @if(auth()->user()->isAdminStaff() && in_array($appointment->Status,['Scheduled','Confirmed']))
                <a href="{{ route('reminders.create') }}?appointment_id={{ $appointment->Appointment_ID }}" class="btn btn-sm btn-outline-primary">+ Add</a>
                @endif
            </div>
            @if($appointment->reminders->count())
            <div class="table-responsive"><table class="table table-sm mb-0">
                <thead><tr><th>Type</th><th>Scheduled</th><th>Status</th></tr></thead>
                <tbody>@foreach($appointment->reminders as $r)
                <tr>
                    <td>{{ $r->Reminder_Type }}</td>
                    <td>{{ $r->Schedule_Time->format('d M Y H:i') }}</td>
                    <td><span class="badge bg-{{ $r->Delivery_Status=='Sent'?'success':($r->Delivery_Status=='Failed'?'danger':'secondary') }}">{{ $r->Delivery_Status }}</span></td>
                </tr>
                @endforeach</tbody>
            </table></div>
            @else<p class="text-muted p-3 mb-0 small">No reminders set.</p>@endif
        </div>
        @endif

        {{-- Medical Record --}}
        @if($appointment->medicalRecord)
        <div class="card">
            <div class="card-header"><i class="bi bi-file-medical me-1"></i>Medical Record</div>
            <div class="p-3">
                <dl class="row small mb-0">
                    <dt class="col-4 text-muted">Visit Date</dt><dd class="col-8">{{ $appointment->medicalRecord->Visit_Date->format('d M Y') }}</dd>
                    <dt class="col-4 text-muted">Clinical Notes</dt><dd class="col-8">{{ $appointment->medicalRecord->Clinical_Notes ?? '—' }}</dd>
                    @if($appointment->medicalRecord->X_File_References)
                    <dt class="col-4 text-muted">X-Rays</dt><dd class="col-8">{{ $appointment->medicalRecord->X_File_References }}</dd>
                    @endif
                </dl>
                <a href="{{ route('medical-records.show',$appointment->medicalRecord) }}" class="btn btn-sm btn-outline-primary mt-2">View Full Record</a>
            </div>
        </div>
        @elseif(auth()->user()->isDentist() && $appointment->Status==='Completed')
        <div class="card">
            <div class="card-body">
                <p class="text-muted small">No medical record yet for this appointment.</p>
                <a href="{{ route('medical-records.create') }}?appointment_id={{ $appointment->Appointment_ID }}" class="btn btn-sm btn-outline-success">
                    <i class="bi bi-file-plus me-1"></i>Create Medical Record
                </a>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
