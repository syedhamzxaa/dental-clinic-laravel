@extends('layouts.app')
@section('title','Patient Profile')
@section('content')
<div class="page-header d-flex justify-content-between align-items-center">
    <h1><i class="bi bi-person me-2"></i>{{ $patient->First_Name }} {{ $patient->Last_Name }}</h1>
    @if(auth()->user()->isAdminStaff())
    <a href="{{ route('patients.edit',$patient) }}" class="btn btn-outline-secondary"><i class="bi bi-pencil me-1"></i>Edit</a>
    @endif
</div>
<div class="row g-4">
    <div class="col-md-4">
        <div class="card p-3">
            <h6 class="fw-bold border-bottom pb-2">Patient Info</h6>
            <dl class="row mb-0 small">
                <dt class="col-5 text-muted">ID</dt><dd class="col-7">{{ $patient->Patient_ID }}</dd>
                <dt class="col-5 text-muted">DOB</dt><dd class="col-7">{{ $patient->DOB->format('d M Y') }}</dd>
                <dt class="col-5 text-muted">Phone</dt><dd class="col-7">{{ $patient->Phone }}</dd>
                <dt class="col-5 text-muted">Email</dt><dd class="col-7">{{ $patient->Email ?? '—' }}</dd>
                <dt class="col-5 text-muted">Emergency</dt><dd class="col-7">{{ $patient->Emergency_Contact }}</dd>
            </dl>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card mb-3">
            <div class="card-header">Appointments</div>
            <div class="table-responsive"><table class="table table-sm mb-0">
                <thead><tr><th>Date</th><th>Dentist</th><th>Status</th><th></th></tr></thead>
                <tbody>@forelse($patient->appointments as $a)
                <tr><td>{{ $a->Appt_Date->format('d M Y') }}</td>
                    <td>Dr. {{ $a->dentist->staff->Last_Name }}</td>
                    <td><span class="badge bg-{{ $a->Status=='Completed'?'success':($a->Status=='Cancelled'?'danger':($a->Status=='Confirmed'?'secondary':'primary')) }}">{{ $a->Status }}</span></td>
                    <td><a href="{{ route('appointments.show',$a) }}" class="btn btn-sm btn-outline-primary">View</a></td>
                </tr>
                @empty<tr><td colspan="4" class="text-muted text-center">No appointments yet.</td></tr>
                @endforelse</tbody>
            </table></div>
        </div>
        @if($patient->medicalRecords->count())
        <div class="card">
            <div class="card-header">Medical Records</div>
            <div class="table-responsive"><table class="table table-sm mb-0">
                <thead><tr><th>Visit Date</th><th>Dentist</th><th>Plans</th><th>Rx</th><th></th></tr></thead>
                <tbody>@foreach($patient->medicalRecords as $r)
                <tr><td>{{ $r->Visit_Date->format('d M Y') }}</td>
                    <td>Dr. {{ $r->dentist->staff->Last_Name }}</td>
                    <td>{{ $r->treatmentPlans->count() }}</td>
                    <td>{{ $r->prescriptions->count() }}</td>
                    <td><a href="{{ route('medical-records.show',$r) }}" class="btn btn-sm btn-outline-primary">View</a></td>
                </tr>
                @endforeach</tbody>
            </table></div>
        </div>
        @endif
    </div>
</div>
@endsection
