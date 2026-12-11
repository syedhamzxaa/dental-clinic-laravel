@extends('layouts.app')
@section('title','Dentist Profile')
@section('content')
<div class="page-header d-flex justify-content-between">
    <div><h1><i class="bi bi-person-badge me-2"></i>Dr. {{ $dentist->staff->First_Name }} {{ $dentist->staff->Last_Name }}</h1>
        <p class="text-muted">{{ $dentist->Specialization }}</p></div>
    <a href="{{ route('dentists.edit',$dentist) }}" class="btn btn-outline-secondary"><i class="bi bi-pencil me-1"></i>Edit</a>
</div>
<div class="row g-4">
    <div class="col-md-4">
        <div class="card p-3">
            <h6 class="fw-bold border-bottom pb-2">Profile</h6>
            <dl class="row small mb-0">
                <dt class="col-5 text-muted">License</dt><dd class="col-7"><code>{{ $dentist->License_Number }}</code></dd>
                <dt class="col-5 text-muted">Specialization</dt><dd class="col-7">{{ $dentist->Specialization }}</dd>
                <dt class="col-5 text-muted">Experience</dt><dd class="col-7">{{ $dentist->Experience_Years }} yrs</dd>
                <dt class="col-5 text-muted">Status</dt><dd class="col-7"><span class="badge bg-{{ $dentist->Status=='Active'?'success':'secondary' }}">{{ $dentist->Status }}</span></dd>
                <dt class="col-5 text-muted">Hire Date</dt><dd class="col-7">{{ $dentist->staff->Hire_Date->format('d M Y') }}</dd>
                @if($dentist->Notes)<dt class="col-5 text-muted">Notes</dt><dd class="col-7">{{ $dentist->Notes }}</dd>@endif
            </dl>
        </div>
        <div class="card mt-3 p-3">
            <h6 class="fw-bold border-bottom pb-2">Open Slots</h6>
            @forelse($dentist->availabilitySlots->where('Is_Booked',false)->take(5) as $slot)
            <div class="small py-1 border-bottom">
                {{ $slot->Work_Date->format('d M Y') }} — {{ $slot->Start_Time }}–{{ $slot->End_Time }}
            </div>
            @empty<p class="text-muted small">No open slots.</p>@endforelse
            <a href="{{ route('slots.create') }}?dentist_id={{ $dentist->Staff_ID }}" class="btn btn-sm btn-outline-primary mt-2">+ Add Slot</a>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">Recent Appointments</div>
            <div class="table-responsive"><table class="table table-sm mb-0">
                <thead><tr><th>Date</th><th>Patient</th><th>Status</th><th></th></tr></thead>
                <tbody>@forelse($dentist->appointments->take(10) as $a)
                <tr><td>{{ $a->Appt_Date->format('d M Y') }}</td>
                    <td>{{ $a->patient->First_Name }} {{ $a->patient->Last_Name }}</td>
                    <td><span class="badge bg-{{ $a->Status=='Completed'?'success':($a->Status=='Cancelled'?'danger':($a->Status=='Confirmed'?'secondary':'primary')) }}">{{ $a->Status }}</span></td>
                    <td><a href="{{ route('appointments.show',$a) }}" class="btn btn-sm btn-outline-primary">View</a></td>
                </tr>
                @empty<tr><td colspan="4" class="text-muted text-center">No appointments.</td></tr>
                @endforelse</tbody>
            </table></div>
        </div>
    </div>
</div>
@endsection
