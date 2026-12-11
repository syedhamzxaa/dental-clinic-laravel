@extends('layouts.app')
@section('title','Medical Record #{{ $medicalRecord->Record_ID }}')
@section('content')
<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h1><i class="bi bi-file-medical me-2"></i>Medical Record #{{ $medicalRecord->Record_ID }}</h1>
        <p class="text-muted">{{ $medicalRecord->patient->First_Name }} {{ $medicalRecord->patient->Last_Name }} &bull; Visit: {{ $medicalRecord->Visit_Date->format('d M Y') }}</p>
    </div>
    @if(auth()->user()->isDentist())
    <a href="{{ route('medical-records.edit',$medicalRecord) }}" class="btn btn-outline-secondary"><i class="bi bi-pencil me-1"></i>Edit</a>
    @endif
</div>

<div class="row g-4">
    <div class="col-md-4">
        <div class="card p-3 mb-3">
            <h6 class="fw-bold border-bottom pb-2">Visit Summary</h6>
            <dl class="row small mb-0">
                <dt class="col-5 text-muted">Patient</dt><dd class="col-7">{{ $medicalRecord->patient->First_Name }} {{ $medicalRecord->patient->Last_Name }}</dd>
                <dt class="col-5 text-muted">Dentist</dt><dd class="col-7">Dr. {{ $medicalRecord->dentist->staff->First_Name }} {{ $medicalRecord->dentist->staff->Last_Name }}</dd>
                <dt class="col-5 text-muted">Appt #</dt><dd class="col-7"><a href="{{ route('appointments.show',$medicalRecord->Appointment_ID) }}">#{{ $medicalRecord->Appointment_ID }}</a></dd>
                <dt class="col-5 text-muted">Visit Date</dt><dd class="col-7">{{ $medicalRecord->Visit_Date->format('d M Y') }}</dd>
                @if($medicalRecord->X_File_References)
                <dt class="col-5 text-muted">X-Rays</dt><dd class="col-7"><small>{{ $medicalRecord->X_File_References }}</small></dd>
                @endif
            </dl>
        </div>
        @if($medicalRecord->Clinical_Notes)
        <div class="card p-3 mb-3">
            <h6 class="fw-bold border-bottom pb-2">Clinical Notes</h6>
            <p class="small mb-0">{{ $medicalRecord->Clinical_Notes }}</p>
        </div>
        @endif
        @if(auth()->user()->isDentist())
        <div class="card p-3">
            <h6 class="fw-bold border-bottom pb-2">Add to Record</h6>
            <div class="d-grid gap-2">
                <a href="{{ route('treatment-plans.create',$medicalRecord) }}" class="btn btn-sm btn-outline-primary">
                    <i class="bi bi-clipboard-plus me-1"></i>New Treatment Plan (BR9)
                </a>
                <a href="{{ route('prescriptions.create',$medicalRecord) }}" class="btn btn-sm btn-outline-success">
                    <i class="bi bi-capsule me-1"></i>New Prescription (BR11)
                </a>
            </div>
        </div>
        @endif
    </div>

    <div class="col-md-8">
        {{-- Treatment Plans --}}
        <div class="card mb-3">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-clipboard-check me-1"></i>Treatment Plans</span>
                <span class="badge bg-secondary">{{ $medicalRecord->treatmentPlans->count() }}</span>
            </div>
            @forelse($medicalRecord->treatmentPlans as $plan)
            <div class="p-3 border-bottom">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div>
                        <strong>Plan #{{ $plan->Plan_ID }}</strong>
                        <span class="badge ms-2 bg-{{ $plan->Status=='Completed'?'success':($plan->Status=='Cancelled'?'danger':($plan->Status=='In Progress'?'primary':'secondary')) }}">{{ $plan->Status }}</span>
                        <div class="text-muted small mt-1">Created: {{ $plan->Creation_Date->format('d M Y') }}</div>
                    </div>
                    @if(auth()->user()->isDentist())
                    <div class="d-flex gap-1">
                        <a href="{{ route('treatment-plans.edit',$plan) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                        <a href="{{ route('treatment-procedures.create',$plan) }}" class="btn btn-sm btn-outline-primary">+Proc</a>
                        <form method="POST" action="{{ route('treatment-plans.destroy',$plan) }}" onsubmit="return confirm('Delete plan?')">@csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">Del</button>
                        </form>
                    </div>
                    @endif
                </div>
                <p class="small mb-2"><strong>Diagnosis:</strong> {{ $plan->Diagnosis }}</p>
                @if($plan->procedures->count())
                <table class="table table-sm table-bordered mb-0">
                    <thead class="table-light"><tr><th>Code</th><th>Procedure</th><th>Tooth</th><th>Cost</th><th></th></tr></thead>
                    <tbody>@foreach($plan->procedures as $proc)
                    <tr>
                        <td><code>{{ $proc->Procedure_Code }}</code></td>
                        <td>{{ $proc->Procedure_Name }}</td>
                        <td>{{ $proc->Tooth_Number ?? '—' }}</td>
                        <td>PKR {{ number_format($proc->Cost,2) }}</td>
                        <td>@if(auth()->user()->isDentist())
                            <form method="POST" action="{{ route('treatment-procedures.destroy',$proc) }}" onsubmit="return confirm('Remove?')">@csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger py-0 px-1">✕</button>
                            </form>
                            @endif</td>
                    </tr>
                    @endforeach</tbody>
                    <tfoot><tr class="table-light"><td colspan="3" class="text-end fw-semibold">Total</td>
                        <td class="fw-semibold">PKR {{ number_format($plan->procedures->sum('Cost'),2) }}</td><td></td>
                    </tr></tfoot>
                </table>
                @else<p class="text-muted small mb-0">No procedures added yet. <a href="{{ route('treatment-procedures.create',$plan) }}">Add one</a></p>@endif
            </div>
            @empty<p class="text-muted p-3 mb-0 small">No treatment plans. <a href="{{ route('treatment-plans.create',$medicalRecord) }}">Add one</a></p>
            @endforelse
        </div>

        {{-- Prescriptions --}}
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-capsule me-1"></i>Prescriptions</span>
                <span class="badge bg-secondary">{{ $medicalRecord->prescriptions->count() }}</span>
            </div>
            @forelse($medicalRecord->prescriptions as $rx)
            <div class="p-3 border-bottom d-flex justify-content-between align-items-start">
                <div>
                    <strong>{{ $rx->Medication_Name }}</strong>
                    <div class="text-muted small">{{ $rx->Dosage_Instruction }}</div>
                    <div class="text-muted small">Duration: {{ $rx->Duration_Days }} days &bull; Issued: {{ $rx->Issue_Date->format('d M Y') }}</div>
                </div>
                @if(auth()->user()->isDentist())
                <div class="d-flex gap-1">
                    <a href="{{ route('prescriptions.edit',$rx) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                    <form method="POST" action="{{ route('prescriptions.destroy',$rx) }}" onsubmit="return confirm('Delete?')">@csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger">Del</button>
                    </form>
                </div>
                @endif
            </div>
            @empty<p class="text-muted p-3 mb-0 small">No prescriptions issued.</p>@endforelse
        </div>
    </div>
</div>
@endsection
