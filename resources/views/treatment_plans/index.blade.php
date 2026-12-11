@extends('layouts.app')
@section('title', 'Treatment Plans')
@section('content')
<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h1><i class="bi bi-clipboard-check me-2"></i>Treatment Plans</h1>
        <p class="text-muted">Manage and track active dental treatment plans and procedures</p>
    </div>
    @if(auth()->user()->isDentist())
    <span class="text-muted small"><i class="bi bi-info-circle me-1"></i>To create a new plan, select a patient from <a href="{{ route('medical-records.index') }}">Medical Records</a>.</span>
    @endif
</div>

<div class="card">
    <div class="card-header-styled">
        <span>Active Treatment Plans</span>
        <span class="badge bg-primary">{{ $plans->count() }} Total</span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>Plan #</th>
                    @if(!auth()->user()->isPatient())
                        <th>Patient</th>
                    @endif
                    @if(!auth()->user()->isDentist())
                        <th>Dentist</th>
                    @endif
                    <th>Diagnosis</th>
                    <th>Status</th>
                    <th>Created On</th>
                    <th>Procedures</th>
                    <th>Est. Cost</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($plans as $plan)
                    <tr>
                        <td><strong>#{{ $plan->Plan_ID }}</strong></td>
                        @if(!auth()->user()->isPatient())
                            <td>
                                {{ $plan->medicalRecord->patient->First_Name }} 
                                {{ $plan->medicalRecord->patient->Last_Name }}
                            </td>
                        @endif
                        @if(!auth()->user()->isDentist())
                            <td>
                                Dr. {{ $plan->medicalRecord->dentist->staff->First_Name }} 
                                {{ $plan->medicalRecord->dentist->staff->Last_Name }}
                            </td>
                        @endif
                        <td>{{ $plan->Diagnosis }}</td>
                        <td>
                            <span class="badge bg-{{ $plan->Status == 'Completed' ? 'success' : ($plan->Status == 'Cancelled' ? 'danger' : ($plan->Status == 'In Progress' ? 'primary' : 'secondary')) }}">
                                {{ $plan->Status }}
                            </span>
                        </td>
                        <td>{{ $plan->Creation_Date->format('d M Y') }}</td>
                        <td>
                            <span class="badge bg-secondary">{{ $plan->procedures->count() }} procs</span>
                        </td>
                        <td>PKR {{ number_format($plan->total_cost, 2) }}</td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('medical-records.show', $plan->Record_ID) }}" class="btn btn-sm btn-outline-secondary">
                                    <i class="bi bi-eye"></i> View Record
                                </a>
                                @if(auth()->user()->isDentist())
                                    <a href="{{ route('treatment-plans.edit', $plan) }}" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-pencil"></i> Edit
                                    </a>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center text-muted py-4 small">
                            <i class="bi bi-clipboard-x fs-4 d-block mb-2"></i>
                            No treatment plans found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
