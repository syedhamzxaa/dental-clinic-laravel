@extends('layouts.app')
@section('title','Patient Dashboard')
@section('content')
<div class="page-header d-flex justify-content-between align-items-center">
    <div><h1><i class="bi bi-speedometer2 me-2"></i>Welcome, {{ $patient->First_Name }}!</h1>
        <p class="text-muted mb-0">Patient Dashboard</p></div>
    <a href="{{ route('appointments.create') }}" class="btn btn-primary"><i class="bi bi-plus-circle me-1"></i>Book Appointment</a>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4"><div class="card text-center p-3">
        <div style="font-size:2rem;color:#0d6efd"><i class="bi bi-calendar-check"></i></div>
        <div class="fs-4 fw-bold">{{ $upcoming->count() }}</div>
        <div class="text-muted small">Upcoming Appointments</div>
    </div></div>
    <div class="col-md-4"><div class="card text-center p-3">
        <div style="font-size:2rem;color:#dc3545"><i class="bi bi-receipt"></i></div>
        <div class="fs-4 fw-bold">{{ $unpaidInvoices->count() }}</div>
        <div class="text-muted small">Unpaid Invoices</div>
    </div></div>
    <div class="col-md-4"><div class="card text-center p-3">
        <div style="font-size:2rem;color:#198754"><i class="bi bi-check-circle"></i></div>
        <div class="fs-4 fw-bold">{{ $history->count() }}</div>
        <div class="text-muted small">Past Appointments</div>
    </div></div>
</div>

@if($upcoming->count())
<div class="card mb-4">
    <div class="card-header d-flex justify-content-between"><span><i class="bi bi-calendar-event me-1"></i>Upcoming Appointments</span></div>
    <div class="table-responsive"><table class="table table-hover mb-0">
        <thead><tr><th>Date</th><th>Time</th><th>Dentist</th><th>Specialization</th><th>Status</th><th>Actions</th></tr></thead>
        <tbody>@foreach($upcoming as $a)
        <tr>
            <td>{{ $a->Appt_Date->format('d M Y') }}</td>
            <td>{{ $a->Start_Time }} – {{ $a->End_Time }}</td>
            <td>Dr. {{ $a->dentist->staff->Last_Name }}</td>
            <td>{{ $a->dentist->Specialization }}</td>
            <td><span class="badge" style="background:{{ $a->Status=='Scheduled'?'#0d6efd':($a->Status=='Confirmed'?'#6f42c1':'#198754') }}">{{ $a->Status }}</span></td>
            <td><a href="{{ route('appointments.show',$a) }}" class="btn btn-sm btn-outline-primary">View</a></td>
        </tr>
        @endforeach</tbody>
    </table></div>
</div>
@endif

@if($unpaidInvoices->count())
<div class="card mb-4">
    <div class="card-header text-danger"><i class="bi bi-exclamation-circle me-1"></i>Outstanding Invoices</div>
    <div class="table-responsive"><table class="table table-hover mb-0">
        <thead><tr><th>Invoice #</th><th>Amount</th><th>Status</th><th></th></tr></thead>
        <tbody>@foreach($unpaidInvoices as $inv)
        <tr>
            <td>#{{ $inv->Invoice_ID }}</td>
            <td>PKR {{ number_format($inv->Total_Amt,2) }}</td>
            <td><span class="badge bg-danger">{{ $inv->Status }}</span></td>
            <td><a href="{{ route('invoices.show',$inv) }}" class="btn btn-sm btn-outline-danger">View</a></td>
        </tr>
        @endforeach</tbody>
    </table></div>
</div>
@endif
@endsection
