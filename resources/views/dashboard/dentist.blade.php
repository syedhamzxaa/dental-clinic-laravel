@extends('layouts.app')
@section('title','Dentist Dashboard')
@section('content')
<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h1><i class="bi bi-person-badge me-2"></i>Dr. {{ $dentist->staff->Last_Name }}</h1>
        <p class="text-muted mb-0">{{ $dentist->Specialization }} — {{ $dentist->Experience_Years }} yrs experience</p>
    </div>
    <div>
        <a href="{{ route('slots.create') }}" class="btn btn-primary"><i class="bi bi-plus-circle me-1"></i>Add Slot</a>
    </div>
</div>

<div class="row g-3 mb-4">
    {{-- Array map keys match your Controller $stats array exactly --}}
    @foreach([
        ['Total Appts','total_appointments','bi-calendar-check','#0d6efd'],
        ['Completed','completed','bi-check-circle','#198754'],
        ['Cancelled','cancelled','bi-x-circle','#dc3545'],
        ['Open Slots','open_slots','bi-clock','#fd7e14']
    ] as [$label,$key,$icon,$color])
    <div class="col-md-3">
        <div class="card text-center p-3">
            <div style="font-size:2rem;color:{{ $color }}"><i class="bi {{ $icon }}"></i></div>
            <div class="fs-4 fw-bold">{{ $stats[$key] ?? 0 }}</div>
            <div class="text-muted small">{{ $label }}</div>
        </div>
    </div>
    @endforeach
</div>

@if($todayAppointments->count())
<div class="card mb-4">
    <div class="card-header"><i class="bi bi-sun me-1"></i>Today's Schedule ({{ now()->format('d M Y') }})</div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>Time</th>
                    <th>Patient</th>
                    <th>Notes</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach($todayAppointments as $a)
                <tr>
                    <td>{{ $a->Start_Time }}–{{ $a->End_Time }}</td>
                    <td>{{ $a->patient->First_Name }} {{ $a->patient->Last_Name }}</td>
                    <td>{{ $a->Notes ?? '—' }}</td>
                    <td>
                        <span class="badge bg-{{ $a->Status=='Scheduled'?'primary':($a->Status=='Confirmed'?'purple':'success') }}"/>
                            {{ $a->Status }}
                        </span>
                    </td>
                    <td><a href="{{ route('appointments.show',$a) }}" class="btn btn-sm btn-outline-primary">View</a></td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@else
<div class="alert alert-info"><i class="bi bi-info-circle me-1"></i>No appointments scheduled for today.</div>
@endif
@endsection