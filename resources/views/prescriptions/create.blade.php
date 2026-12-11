@extends('layouts.app')
@section('title','Add Prescription')
@section('content')
<div class="page-header">
    <h1><i class="bi bi-capsule me-2"></i>Add Prescription</h1>
    <p class="text-muted">BR11: For Medical Record #{{ $medicalRecord->Record_ID }}. Duration must be ≥ 1 day; Issue Date cannot be in the future.</p>
</div>
<div class="card p-4" style="max-width:520px">
    <form method="POST" action="{{ route('prescriptions.store',$medicalRecord) }}">@csrf
        <div class="mb-3"><label class="form-label fw-semibold">Medication Name</label>
            <input name="Medication_Name" class="form-control @error('Medication_Name') is-invalid @enderror"
                value="{{ old('Medication_Name') }}" placeholder="e.g. Amoxicillin" required>
            @error('Medication_Name')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3"><label class="form-label fw-semibold">Dosage Instructions</label>
            <textarea name="Dosage_Instruction" class="form-control @error('Dosage_Instruction') is-invalid @enderror"
                rows="2" placeholder="e.g. 500mg – three times daily after meals" required>{{ old('Dosage_Instruction') }}</textarea>
            @error('Dosage_Instruction')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="row g-3 mb-4">
            <div class="col-6"><label class="form-label fw-semibold">Duration (Days)</label>
                <input name="Duration_Days" type="number" min="1" class="form-control @error('Duration_Days') is-invalid @enderror"
                    value="{{ old('Duration_Days') }}" required>
                @error('Duration_Days')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-6"><label class="form-label fw-semibold">Issue Date</label>
                <input name="Issue_Date" type="date" class="form-control @error('Issue_Date') is-invalid @enderror"
                    value="{{ old('Issue_Date', now()->toDateString()) }}"
                    max="{{ now()->toDateString() }}" required>
                @error('Issue_Date')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">Add Prescription</button>
            <a href="{{ route('medical-records.show',$medicalRecord) }}" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
