@extends('layouts.app')
@section('title','Medical Records')
@section('content')
<div class="page-header d-flex justify-content-between align-items-center">
    <h1><i class="bi bi-file-medical me-2"></i>Medical Records</h1>
    @if(auth()->user()->isDentist())
    <a href="{{ route('medical-records.create') }}" class="btn btn-primary">New Record</a>
    @endif
</div>
<div class="card">
    <div class="table-responsive"><table class="table table-hover mb-0">
        <thead><tr><th>#</th><th>Visit Date</th><th>Patient</th><th>Dentist</th><th>Appt #</th><th>Plans</th><th>Rx</th><th>Actions</th></tr></thead>
        <tbody>@forelse($records as $rec)
        <tr>
            <td>{{ $rec->Record_ID }}</td>
            <td>{{ $rec->Visit_Date->format('d M Y') }}</td>
            <td>{{ $rec->patient->First_Name }} {{ $rec->patient->Last_Name }}</td>
            <td>Dr. {{ $rec->dentist->staff->Last_Name }}</td>
            <td><a href="{{ route('appointments.show',$rec->Appointment_ID) }}">#{{ $rec->Appointment_ID }}</a></td>
            <td><span class="badge bg-secondary">{{ $rec->treatmentPlans->count() }}</span></td>
            <td><span class="badge bg-secondary">{{ $rec->prescriptions->count() }}</span></td>
            <td><a href="{{ route('medical-records.show',$rec) }}" class="btn btn-sm btn-outline-primary">View</a></td>
        </tr>
        @empty<tr><td colspan="8" class="text-center text-muted py-4">No medical records found.</td></tr>
        @endforelse</tbody>
    </table></div>
    <div class="card-footer">{{ $records->links() }}</div>
</div>
@endsection
