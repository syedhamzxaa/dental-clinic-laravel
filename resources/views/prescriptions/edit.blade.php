@extends('layouts.app')
@section('title','Edit Prescription')
@section('content')
<div class="page-header"><h1><i class="bi bi-pencil me-2"></i>Edit Prescription #{{ $prescription->Prescription_ID }}</h1></div>
<div class="card p-4" style="max-width:520px">
    <form method="POST" action="{{ route('prescriptions.update',$prescription) }}">@csrf @method('PATCH')
        <div class="mb-3"><label class="form-label fw-semibold">Medication Name</label>
            <input name="Medication_Name" class="form-control"
                value="{{ old('Medication_Name',$prescription->Medication_Name) }}" required>
        </div>
        <div class="mb-3"><label class="form-label fw-semibold">Dosage Instructions</label>
            <textarea name="Dosage_Instruction" class="form-control" rows="2" required>{{ old('Dosage_Instruction',$prescription->Dosage_Instruction) }}</textarea>
        </div>
        <div class="row g-3 mb-4">
            <div class="col-6"><label class="form-label fw-semibold">Duration (Days)</label>
                <input name="Duration_Days" type="number" min="1" class="form-control"
                    value="{{ old('Duration_Days',$prescription->Duration_Days) }}" required>
            </div>
            <div class="col-6"><label class="form-label fw-semibold">Issue Date</label>
                <input name="Issue_Date" type="date" class="form-control"
                    value="{{ old('Issue_Date',$prescription->Issue_Date->format('Y-m-d')) }}"
                    max="{{ now()->toDateString() }}" required>
            </div>
        </div>
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">Update</button>
            <a href="{{ route('medical-records.show',$prescription->Record_ID) }}" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
