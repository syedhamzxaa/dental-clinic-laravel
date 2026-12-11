@extends('layouts.app')
@section('title','Admin Dashboard')
@section('content')
<div class="page-header"><h1><i class="bi bi-speedometer2 me-2"></i>Admin Dashboard</h1>
    <p class="text-muted mb-0">Dental Clinic Management Overview</p></div>
<div class="row g-3 mb-4">
    <div class="col-md-2"><div class="card text-center p-3">
        <div style="font-size:2rem;color:#0d6efd"><i class="bi bi-people"></i></div>
        <div class="fs-4 fw-bold">{{ $stats['total_patients'] }}</div>
        <div class="text-muted small">Patients</div>
    </div></div>
    <div class="col-md-2"><div class="card text-center p-3">
        <div style="font-size:2rem;color:#6f42c1"><i class="bi bi-calendar"></i></div>
        <div class="fs-4 fw-bold">{{ $stats['total_appointments_today'] }}</div>
        <div class="text-muted small">Appts Today</div>
    </div></div>
    <div class="col-md-2"><div class="card text-center p-3">
        <div style="font-size:2rem;color:#0d6efd"><i class="bi bi-hourglass"></i></div>
        <div class="fs-4 fw-bold">{{ $stats['scheduled'] }}</div>
        <div class="text-muted small">Scheduled</div>
    </div></div>
    <div class="col-md-2"><div class="card text-center p-3">
        <div style="font-size:2rem;color:#6f42c1"><i class="bi bi-check2-square"></i></div>
        <div class="fs-4 fw-bold">{{ $stats['confirmed'] }}</div>
        <div class="text-muted small">Confirmed</div>
    </div></div>
    <div class="col-md-2"><div class="card text-center p-3">
        <div style="font-size:2rem;color:#dc3545"><i class="bi bi-receipt"></i></div>
        <div class="fs-4 fw-bold">{{ $stats['unpaid_invoices'] }}</div>
        <div class="text-muted small">Unpaid Invoices</div>
    </div></div>
    <div class="col-md-2"><div class="card text-center p-3">
        <div style="font-size:2rem;color:#fd7e14"><i class="bi bi-bell"></i></div>
        <div class="fs-4 fw-bold">{{ $stats['pending_reminders'] }}</div>
        <div class="text-muted small">Pending Reminders</div>
    </div></div>
</div>
<div class="row g-4">
    <div class="col-md-7">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-calendar-check me-1"></i>Today's Appointments</span>
                <a href="{{ route('appointments.create') }}" class="btn btn-sm btn-primary">+ Book</a>
            </div>
            @if($todayAppointments->count())
            <div class="table-responsive"><table class="table table-hover mb-0">
                <thead><tr><th>Time</th><th>Patient</th><th>Dentist</th><th>Status</th><th></th></tr></thead>
                <tbody>@foreach($todayAppointments as $a)
                <tr><td>{{ $a->Start_Time }}</td>
                   <td>{{ $a->p_first ?? 'N/A' }} {{ $a->p_last ?? '' }}</td>
<td>Dr. {{ $a->d_last ?? 'N/A' }}</td>
                    <td><span class="badge bg-{{ $a->Status=='Scheduled'?'primary':($a->Status=='Confirmed'?'secondary':'success') }}">{{ $a->Status }}</span></td>
                    <td><a href="{{ route('appointments.show',$a) }}" class="btn btn-sm btn-outline-primary">View</a></td>
                </tr>
                @endforeach</tbody>
            </table></div>
            @else<p class="text-muted p-3 mb-0">No appointments scheduled for today.</p>@endif
        </div>
    </div>
    <div class="col-md-5">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-receipt me-1"></i>Recent Invoices</span>
                <a href="{{ route('invoices.index') }}" class="btn btn-sm btn-outline-secondary">View All</a>
            </div>
            <ul class="list-group list-group-flush">@foreach($recentInvoices as $inv)
            <li class="list-group-item d-flex justify-content-between">
                <div><small class="text-muted">#{{ $inv->Invoice_ID }}</small><br>
                    {{ $inv->appointment->patient->First_Name }} {{ $inv->appointment->patient->Last_Name }}
                </div>
                <div class="text-end"><strong>PKR {{ number_format($inv->Total_Amt,0) }}</strong><br>
                    <span class="badge bg-{{ $inv->Status=='Paid'?'success':($inv->Status=='Partial'?'warning':'danger') }}">{{ $inv->Status }}</span>
                </div>
            </li>
            @endforeach</ul>
        </div>
        <div class="card mt-3">
            <div class="card-header"><i class="bi bi-lightning me-1"></i>Quick Actions</div>
            <div class="card-body d-grid gap-2">
                <a href="{{ route('appointments.create') }}" class="btn btn-outline-primary btn-sm"><i class="bi bi-calendar-plus me-1"></i>Book Appointment</a>
                <a href="{{ route('patients.create') }}" class="btn btn-outline-success btn-sm"><i class="bi bi-person-plus me-1"></i>Add Patient</a>
                <a href="{{ route('invoices.create') }}" class="btn btn-outline-danger btn-sm"><i class="bi bi-receipt me-1"></i>Create Invoice</a>
                <a href="{{ route('slots.create') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-clock-history me-1"></i>Add Slot</a>
            </div>
        </div>
    </div>
</div>
@endsection
