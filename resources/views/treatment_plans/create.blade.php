@extends('layouts.app')
@section('title','Add Treatment Plan')
@section('content')
<div class="page-header">
    <h1><i class="bi bi-clipboard-plus me-2"></i>Add Treatment Plan</h1>
    <p class="text-muted">BR9: For Medical Record #{{ $medicalRecord->Record_ID }}
        ({{ $medicalRecord->patient->First_Name }} {{ $medicalRecord->patient->Last_Name }})</p>
</div>
<div class="card p-4" style="max-width:540px">
    <form method="POST" action="{{ route('treatment-plans.store',$medicalRecord) }}">@csrf
        <div class="mb-3"><label class="form-label fw-semibold">Diagnosis</label>
            <textarea name="Diagnosis" class="form-control @error('Diagnosis') is-invalid @enderror"
                rows="3" required>{{ old('Diagnosis') }}</textarea>
            @error('Diagnosis')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3"><label class="form-label fw-semibold">Status</label>
            <select name="Status" class="form-select" required>
                @foreach(\App\Models\TreatmentPlan::STATUSES as $s)
                <option value="{{ $s }}" {{ old('Status','Pending')===$s?'selected':'' }}>{{ $s }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-4"><label class="form-label fw-semibold">Creation Date</label>
            <input name="Creation_Date" type="date" class="form-control"
                value="{{ old('Creation_Date', now()->toDateString()) }}" required>
        </div>
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">Add Plan</button>
            <a href="{{ route('medical-records.show',$medicalRecord) }}" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
