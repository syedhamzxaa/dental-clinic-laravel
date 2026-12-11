@extends('layouts.app')
@section('title','Create Invoice')
@section('content')
<div class="page-header">
    <h1><i class="bi bi-receipt me-2"></i>Create Invoice</h1>
    <p class="text-muted">BR6: Invoices can only be created for <strong>Completed</strong> appointments.</p>
</div>
<div class="card p-4" style="max-width:520px">
    <form method="POST" action="{{ route('invoices.store') }}">@csrf
        <div class="mb-3"><label class="form-label fw-semibold">Completed Appointment</label>
            <select name="Appointment_ID" class="form-select @error('Appointment_ID') is-invalid @enderror" required>
                <option value="">— Select Appointment —</option>
                @if($appointment)
                <option value="{{ $appointment->Appointment_ID }}" selected>
                    #{{ $appointment->Appointment_ID }} — {{ $appointment->patient->First_Name }} {{ $appointment->patient->Last_Name }}
                    ({{ $appointment->Appt_Date->format('d M Y') }})
                </option>
                @else
                @foreach($completedWithoutInvoice as $a)
                <option value="{{ $a->Appointment_ID }}" {{ old('Appointment_ID')==$a->Appointment_ID?'selected':'' }}>
                    #{{ $a->Appointment_ID }} — {{ $a->patient->First_Name }} {{ $a->patient->Last_Name }}
                    — Dr. {{ $a->dentist->staff->Last_Name }} ({{ $a->Appt_Date->format('d M Y') }})
                </option>
                @endforeach
                @endif
            </select>
            @error('Appointment_ID')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3"><label class="form-label fw-semibold">Total Amount (PKR)</label>
            <input name="Total_Amt" type="number" step="0.01" min="0.01"
                class="form-control @error('Total_Amt') is-invalid @enderror"
                value="{{ old('Total_Amt') }}" placeholder="e.g. 8500.00" required>
            @error('Total_Amt')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-4"><label class="form-label fw-semibold">Payment Status</label>
            <select name="Status" class="form-select" required>
                @foreach(\App\Models\Invoice::STATUSES as $s)
                <option value="{{ $s }}" {{ old('Status','Unpaid')===$s?'selected':'' }}>{{ $s }}</option>
                @endforeach
            </select>
        </div>
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">Create Invoice</button>
            <a href="{{ route('invoices.index') }}" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
