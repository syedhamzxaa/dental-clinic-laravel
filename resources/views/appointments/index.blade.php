@extends('layouts.app')
@section('title','Appointments')
@section('content')
<div class="page-header d-flex justify-content-between align-items-center">
    <h1><i class="bi bi-calendar-check me-2"></i>Appointments</h1>
    @if(!auth()->user()->isDentist())
    <a href="{{ route('appointments.create') }}" class="btn btn-primary"><i class="bi bi-plus-circle me-1"></i>Book Appointment</a>
    @endif
</div>
<div class="card mb-3 p-2">
    <form method="GET" class="row g-2 align-items-end">
        <div class="col-md-3"><label class="form-label small">Status</label>
            <select name="status" class="form-select form-select-sm">
                <option value="">All Statuses</option>
                @foreach(\App\Models\Appointment::STATUSES as $s)
                <option value="{{ $s }}" {{ request('status')===$s?'selected':'' }}>{{ $s }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-auto"><button class="btn btn-sm btn-outline-primary">Filter</button>
            <a href="{{ route('appointments.index') }}" class="btn btn-sm btn-outline-secondary ms-1">Reset</a>
        </div>
    </form>
</div>
<div class="card">
    <div class="table-responsive"><table class="table table-hover mb-0">
        <thead><tr><th>#</th><th>Date</th><th>Time</th>
            @if(!auth()->user()->isPatient())<th>Patient</th>@endif
            @if(!auth()->user()->isDentist())<th>Dentist</th>@endif
            <th>Status</th><th>Notes</th><th>Actions</th></tr></thead>
        <tbody>@forelse($appointments as $a)
        <tr>
            <td>{{ $a->Appointment_ID }}</td>
            <td>{{ $a->Appt_Date->format('d M Y') }}</td>
            <td>{{ $a->Start_Time }}–{{ $a->End_Time }}</td>
            @if(!auth()->user()->isPatient())
            <td>{{ $a->patient->First_Name }} {{ $a->patient->Last_Name }}</td>
            @endif
            @if(!auth()->user()->isDentist())
            <td>Dr. {{ $a->dentist->staff->Last_Name }}</td>
            @endif
            <td>
                @php $badge=['Scheduled'=>'primary','Confirmed'=>'purple','Completed'=>'success','Cancelled'=>'danger'][$a->Status]??'secondary' @endphp
                <span class="badge" style="background:{{ ['Scheduled'=>'#0d6efd','Confirmed'=>'#6f42c1','Completed'=>'#198754','Cancelled'=>'#dc3545'][$a->Status]??'#6c757d' }}">{{ $a->Status }}</span>
            </td>
            <td><small>{{ Str::limit($a->Notes,30,'…') }}</small></td>
            <td><a href="{{ route('appointments.show',$a) }}" class="btn btn-sm btn-outline-primary">View</a></td>
        </tr>
        @empty<tr><td colspan="8" class="text-center text-muted py-4">No appointments found.</td></tr>
        @endforelse</tbody>
    </table></div>
    <div class="card-footer">{{ $appointments->links() }}</div>
</div>
@endsection
