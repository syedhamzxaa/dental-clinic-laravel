@extends('layouts.app')
@section('title', 'Prescriptions')
@section('content')
<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h1><i class="bi bi-capsule me-2"></i>Prescriptions</h1>
        <p class="text-muted">View and manage medication prescriptions issued during patient visits</p>
    </div>
    @if(auth()->user()->isDentist())
    <span class="text-muted small"><i class="bi bi-info-circle me-1"></i>To issue a new prescription, select a patient from <a href="{{ route('medical-records.index') }}">Medical Records</a>.</span>
    @endif
</div>

<div class="card">
    <div class="card-header-styled">
        <span>Prescriptions History</span>
        <span class="badge bg-primary">{{ $prescriptions->count() }} Total</span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>Rx #</th>
                    @if(!auth()->user()->isPatient())
                        <th>Patient</th>
                    @endif
                    @if(!auth()->user()->isDentist())
                        <th>Dentist</th>
                    @endif
                    <th>Medication Name</th>
                    <th>Dosage Instruction</th>
                    <th>Duration</th>
                    <th>Issue Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($prescriptions as $rx)
                    <tr>
                        <td><strong>#{{ $rx->Prescription_ID }}</strong></td>
                        @if(!auth()->user()->isPatient())
                            <td>
                                {{ $rx->medicalRecord->patient->First_Name }} 
                                {{ $rx->medicalRecord->patient->Last_Name }}
                            </td>
                        @endif
                        @if(!auth()->user()->isDentist())
                            <td>
                                Dr. {{ $rx->medicalRecord->dentist->staff->First_Name }} 
                                {{ $rx->medicalRecord->dentist->staff->Last_Name }}
                            </td>
                        @endif
                        <td><strong>{{ $rx->Medication_Name }}</strong></td>
                        <td>{{ $rx->Dosage_Instruction }}</td>
                        <td>
                            <span class="badge bg-secondary">{{ $rx->Duration_Days }} days</span>
                        </td>
                        <td>{{ $rx->Issue_Date->format('d M Y') }}</td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('medical-records.show', $rx->Record_ID) }}" class="btn btn-sm btn-outline-secondary">
                                    <i class="bi bi-eye"></i> View Record
                                </a>
                                @if(auth()->user()->isDentist())
                                    <a href="{{ route('prescriptions.edit', $rx) }}" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-pencil"></i> Edit
                                    </a>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4 small">
                            <i class="bi bi-capsule-thrashed fs-4 d-block mb-2"></i>
                            No prescriptions found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
