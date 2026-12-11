@extends('layouts.app')
@section('title', 'Treatment Procedures')
@section('content')
<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h1><i class="bi bi-gear me-2"></i>Treatment Procedures</h1>
        <p class="text-muted">A detailed log of all planned or completed clinical dental procedures</p>
    </div>
</div>

<div class="card">
    <div class="card-header-styled">
        <span>Procedures Log</span>
        <span class="badge bg-primary">{{ $procedures->count() }} Total</span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>Code</th>
                    <th>Procedure Name</th>
                    <th>Tooth #</th>
                    <th>Cost</th>
                    <th>Plan #</th>
                    @if(!auth()->user()->isPatient())
                        <th>Patient</th>
                    @endif
                    @if(!auth()->user()->isDentist())
                        <th>Dentist</th>
                    @endif
                    <th>Planned Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($procedures as $proc)
                    <tr>
                        <td><code>{{ $proc->Procedure_Code }}</code></td>
                        <td><strong>{{ $proc->Procedure_Name }}</strong></td>
                        <td>{{ $proc->Tooth_Number ?? '—' }}</td>
                        <td>PKR {{ number_format($proc->Cost, 2) }}</td>
                        <td>#{{ $proc->Plan_ID }}</td>
                        @if(!auth()->user()->isPatient())
                            <td>
                                {{ $proc->treatmentPlan->medicalRecord->patient->First_Name }} 
                                {{ $proc->treatmentPlan->medicalRecord->patient->Last_Name }}
                            </td>
                        @endif
                        @if(!auth()->user()->isDentist())
                            <td>
                                Dr. {{ $proc->treatmentPlan->medicalRecord->dentist->staff->First_Name }} 
                                {{ $proc->treatmentPlan->medicalRecord->dentist->staff->Last_Name }}
                            </td>
                        @endif
                        <td>{{ $proc->treatmentPlan->Creation_Date->format('d M Y') }}</td>
                        <td>
                            <a href="{{ route('medical-records.show', $proc->treatmentPlan->Record_ID) }}" class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-eye"></i> View Record
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center text-muted py-4 small">
                            <i class="bi bi-gear-wide fs-4 d-block mb-2"></i>
                            No procedures found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
