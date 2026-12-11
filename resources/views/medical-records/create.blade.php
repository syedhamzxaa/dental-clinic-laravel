@extends('layouts.app')
@section('title','New Medical Record')
@section('content')
<div class="page-header">
    <h1><i class="bi bi-file-plus me-2"></i>Create Medical Record</h1>
    <p class="text-muted">BR8: One record per completed appointment. Dentist and patient are auto-filled from the appointment.</p>
</div>
<div class="card p-4" style="max-width:560px">
    <form method="POST" action="{{ route('medical-records.store') }}">@csrf
        <div class="mb-3"><label class="form-label fw-semibold">Completed Appointment</label>
            <select name="Appointment_ID" class="form-select @error('Appointment_ID') is-invalid @enderror" required>
                <option value="">— Select —</option>
                @if($selectedAppt)
                <option value="{{ $selectedAppt->Appointment_ID }}" selected>
                    #{{ $selectedAppt->Appointment_ID }} — {{ $selectedAppt->patient->First_Name }} {{ $selectedAppt->patient->Last_Name }}
                    — Dr. {{ $selectedAppt->dentist->staff->Last_Name }} ({{ $selectedAppt->Appt_Date->format('d M Y') }})
                </option>
                @else
                @foreach($appointments as $a)
                <option value="{{ $a->Appointment_ID }}" {{ old('Appointment_ID')==$a->Appointment_ID?'selected':'' }}>
                    #{{ $a->Appointment_ID }} — {{ $a->patient->First_Name }} {{ $a->patient->Last_Name }}
                    — Dr. {{ $a->dentist->staff->Last_Name }} ({{ $a->Appt_Date->format('d M Y') }})
                </option>
                @endforeach
                @endif
            </select>
            @error('Appointment_ID')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3"><label class="form-label fw-semibold">Visit Date</label>
            <input name="Visit_Date" type="date" class="form-control @error('Visit_Date') is-invalid @enderror"
                value="{{ old('Visit_Date', now()->toDateString()) }}" required>
            @error('Visit_Date')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3"><label class="form-label fw-semibold">Clinical Notes</label>
            <textarea name="Clinical_Notes" class="form-control" rows="4">{{ old('Clinical_Notes') }}</textarea>
        </div>
        <div class="mb-4"><label class="form-label fw-semibold">X-Ray File References</label>
            <input name="X_File_References" class="form-control" value="{{ old('X_File_References') }}"
                placeholder="e.g. xrays/patient_periapical_2026.jpg">
        </div>
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">Create Record</button>
            <a href="{{ route('medical-records.index') }}" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
