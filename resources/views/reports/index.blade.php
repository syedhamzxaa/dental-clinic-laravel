@extends('layouts.app')
@section('title','Reports & Analytics')
@section('content')
<div class="page-header">
    <h1><i class="bi bi-bar-chart me-2"></i>Reports & Analytics</h1>
    <p class="text-muted">Dental Clinic Group 9 — Milestone 2 Report Queries</p>
</div>

{{-- KPI Cards --}}
<div class="row g-3 mb-4">
    <div class="col-md-4"><div class="card text-center p-3">
        <div style="font-size:2.2rem;color:#0d6efd"><i class="bi bi-people-fill"></i></div>
        <div class="fs-3 fw-bold">{{ $totalPatients }}</div>
        <div class="text-muted">Total Patients Registered</div>
    </div></div>
    <div class="col-md-4"><div class="card text-center p-3">
        <div style="font-size:2.2rem;color:#6f42c1"><i class="bi bi-calendar-check-fill"></i></div>
        <div class="fs-3 fw-bold">{{ $totalAppointments }}</div>
        <div class="text-muted">Total Appointments</div>
    </div></div>
    <div class="col-md-4"><div class="card text-center p-3">
        <div style="font-size:2.2rem;color:#198754"><i class="bi bi-cash-stack"></i></div>
        <div class="fs-3 fw-bold">PKR {{ number_format($totalRevenue,0) }}</div>
        <div class="text-muted">Total Paid Revenue</div>
    </div></div>
</div>

<div class="row g-4">

{{-- Q2: Upcoming appointments --}}
<div class="col-12">
<div class="card">
    <div class="card-header"><i class="bi bi-calendar-event me-1"></i>Q2 — Upcoming Scheduled / Confirmed Appointments</div>
    <div class="table-responsive"><table class="table table-sm table-hover mb-0">
        <thead><tr><th>Appt #</th><th>Date</th><th>Time</th><th>Patient</th><th>Dentist</th><th>Specialization</th><th>Status</th></tr></thead>
        <tbody>@forelse($upcoming as $a)
        <tr>
            <td><a href="{{ route('appointments.show',$a) }}">#{{ $a->Appointment_ID }}</a></td>
            <td>{{ $a->Appt_Date->format('d M Y') }}</td>
            <td>{{ $a->Start_Time }}–{{ $a->End_Time }}</td>
            <td>{{ $a->patient->First_Name }} {{ $a->patient->Last_Name }}</td>
            <td>Dr. {{ $a->dentist->staff->Last_Name }}</td>
            <td>{{ $a->dentist->Specialization }}</td>
            <td><span class="badge bg-{{ $a->Status=='Confirmed'?'secondary':'primary' }}">{{ $a->Status }}</span></td>
        </tr>
        @empty<tr><td colspan="7" class="text-center text-muted py-3">No upcoming appointments.</td></tr>
        @endforelse</tbody>
    </table></div>
</div>
</div>

{{-- Q3: Revenue per dentist --}}
<div class="col-md-6">
<div class="card h-100">
    <div class="card-header"><i class="bi bi-graph-up me-1"></i>Q3 — Revenue & Workload by Dentist</div>
    <div class="table-responsive"><table class="table table-sm mb-0">
        <thead><tr><th>Dentist</th><th>Specialization</th><th>Completed</th><th>Revenue (PKR)</th></tr></thead>
        <tbody>@foreach($revenueByDentist as $d)
        <tr>
            <td>Dr. {{ $d->staff->Last_Name }}</td>
            <td><small>{{ $d->Specialization }}</small></td>
            <td>{{ $d->completed_count }}</td>
            <td><strong>{{ number_format($d->total_revenue,0) }}</strong></td>
        </tr>
        @endforeach</tbody>
    </table></div>
</div>
</div>

{{-- Q8: Procedure stats --}}
<div class="col-md-6">
<div class="card h-100">
    <div class="card-header"><i class="bi bi-clipboard2-data me-1"></i>Q8 — Treatment Procedure Statistics</div>
    <div class="table-responsive"><table class="table table-sm mb-0">
        <thead><tr><th>Procedure</th><th>Times</th><th>Avg Cost</th><th>Total</th></tr></thead>
        <tbody>@forelse($procedureStats as $p)
        <tr>
            <td>{{ $p->Procedure_Name }}</td>
            <td>{{ $p->times_performed }}</td>
            <td>PKR {{ number_format($p->avg_cost,0) }}</td>
            <td><strong>PKR {{ number_format($p->total_revenue,0) }}</strong></td>
        </tr>
        @empty<tr><td colspan="4" class="text-muted text-center">No procedures yet.</td></tr>
        @endforelse</tbody>
    </table></div>
</div>
</div>

{{-- Q4: Unpaid invoices --}}
<div class="col-md-6">
<div class="card">
    <div class="card-header text-danger"><i class="bi bi-exclamation-triangle me-1"></i>Q4 — Outstanding Invoices (Unpaid / Partial)</div>
    <div class="table-responsive"><table class="table table-sm mb-0">
        <thead><tr><th>Invoice #</th><th>Patient</th><th>Amount</th><th>Status</th><th></th></tr></thead>
        <tbody>@forelse($unpaidInvoices as $inv)
        <tr>
            <td>#{{ $inv->Invoice_ID }}</td>
            <td>{{ $inv->appointment->patient->First_Name }} {{ $inv->appointment->patient->Last_Name }}</td>
            <td><strong>PKR {{ number_format($inv->Total_Amt,2) }}</strong></td>
            <td><span class="badge bg-{{ $inv->Status==='Partial'?'warning':'danger' }}">{{ $inv->Status }}</span></td>
            <td><a href="{{ route('invoices.show',$inv) }}" class="btn btn-sm btn-outline-primary">View</a></td>
        </tr>
        @empty<tr><td colspan="5" class="text-center text-success py-3"><i class="bi bi-check-circle me-1"></i>All invoices paid!</td></tr>
        @endforelse</tbody>
    </table></div>
</div>
</div>

{{-- Q11: Dentist workload --}}
<div class="col-md-6">
<div class="card">
    <div class="card-header"><i class="bi bi-person-lines-fill me-1"></i>Q11 — Dentist Workload Summary</div>
    <div class="table-responsive"><table class="table table-sm mb-0">
        <thead><tr><th>Dentist</th><th>Total</th><th>Completed</th><th>Cancelled</th></tr></thead>
        <tbody>@foreach($dentistWorkload as $d)
        <tr>
            <td>Dr. {{ $d->staff->Last_Name }}<br><small class="text-muted">{{ $d->Specialization }}</small></td>
            <td>{{ $d->appointments_count }}</td>
            <td><span class="text-success">{{ $d->completed_appointments_count }}</span></td>
            <td><span class="text-danger">{{ $d->cancelled_appointments_count }}</span></td>
        </tr>
        @endforeach</tbody>
    </table></div>
</div>
</div>

{{-- Q9: Pending reminders --}}
<div class="col-md-6">
<div class="card">
    <div class="card-header"><i class="bi bi-bell me-1"></i>Q9 — Pending Reminders</div>
    <div class="table-responsive"><table class="table table-sm mb-0">
        <thead><tr><th>Appt</th><th>Patient</th><th>Type</th><th>Scheduled</th></tr></thead>
        <tbody>@forelse($pendingReminders as $r)
        <tr>
            <td><a href="{{ route('appointments.show',$r->Appointment_ID) }}">#{{ $r->Appointment_ID }}</a></td>
            <td>{{ $r->appointment->patient->First_Name }} {{ $r->appointment->patient->Last_Name }}</td>
            <td>{{ $r->Reminder_Type }}</td>
            <td>{{ $r->Schedule_Time->format('d M H:i') }}</td>
        </tr>
        @empty<tr><td colspan="4" class="text-center text-muted py-3">No pending reminders.</td></tr>
        @endforelse</tbody>
    </table></div>
</div>
</div>

{{-- Q12: Monthly summary --}}
<div class="col-md-6">
<div class="card">
    <div class="card-header"><i class="bi bi-calendar-month me-1"></i>Q12 — Monthly Appointment Summary</div>
    <div class="table-responsive"><table class="table table-sm mb-0">
        <thead><tr><th>Month</th><th>Total</th><th>Completed</th><th>Cancelled</th><th>Revenue</th></tr></thead>
        <tbody>@forelse($monthly as $m)
        @php
            $monthName = \Carbon\Carbon::create($m->year,$m->month,1)->format('M Y');
            $rev = $monthlyRevenue->get($m->year.'-'.$m->month);
        @endphp
        <tr>
            <td>{{ $monthName }}</td>
            <td>{{ $m->total }}</td>
            <td class="text-success">{{ $m->completed }}</td>
            <td class="text-danger">{{ $m->cancelled }}</td>
            <td>PKR {{ $rev ? number_format($rev->revenue,0) : '0' }}</td>
        </tr>
        @empty<tr><td colspan="5" class="text-muted text-center">No data yet.</td></tr>
        @endforelse</tbody>
    </table></div>
</div>
</div>

</div>{{-- end row --}}
@endsection
