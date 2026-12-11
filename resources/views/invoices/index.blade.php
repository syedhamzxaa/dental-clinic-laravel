@extends('layouts.app')
@section('title','Invoices')
@section('content')
<div class="page-header d-flex justify-content-between align-items-center">
    <h1><i class="bi bi-receipt me-2"></i>Invoices</h1>
    @if(auth()->user()->isAdminStaff())
    <a href="{{ route('invoices.create') }}" class="btn btn-primary"><i class="bi bi-plus-circle me-1"></i>Create Invoice</a>
    @endif
</div>
<div class="card">
    <div class="table-responsive"><table class="table table-hover mb-0">
        <thead><tr><th>#</th><th>Appointment</th><th>Patient</th><th>Dentist</th><th>Amount</th><th>Status</th><th>Date</th><th>Actions</th></tr></thead>
        <tbody>@forelse($invoices as $inv)
        <tr>
            <td>{{ $inv->Invoice_ID }}</td>
            <td>#{{ $inv->Appointment_ID }}</td>
            <td>{{ $inv->appointment->patient->First_Name }} {{ $inv->appointment->patient->Last_Name }}</td>
            <td>Dr. {{ $inv->appointment->dentist->staff->Last_Name }}</td>
            <td><strong>PKR {{ number_format($inv->Total_Amt,2) }}</strong></td>
            <td><span class="badge bg-{{ $inv->Status=='Paid'?'success':($inv->Status=='Partial'?'warning':'danger') }}">{{ $inv->Status }}</span></td>
            <td>{{ $inv->created_at ? $inv->created_at->format('d M Y') : 'N/A' }}</td>
            <td><a href="{{ route('invoices.show',$inv) }}" class="btn btn-sm btn-outline-primary">View</a></td>
        </tr>
        @empty<tr><td colspan="8" class="text-center text-muted py-4">No invoices found.</td></tr>
        @endforelse</tbody>
    </table></div>
    <div class="card-footer">{{ $invoices->links() }}</div>
</div>
@endsection
