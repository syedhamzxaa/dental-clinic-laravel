@extends('layouts.app')
@section('title','Add Availability Slot')
@section('content')
<div class="page-header">
    <h1><i class="bi bi-clock-history me-2"></i>Add Availability Slot</h1>
    <p class="text-muted">BR12: End time must be after start time. Work date must be today or later.</p>
</div>
<div class="card p-4" style="max-width:480px">
    <form method="POST" action="{{ route('slots.store') }}">@csrf
        <div class="mb-3"><label class="form-label fw-semibold">Dentist</label>
            <select name="Dentist_ID" class="form-select @error('Dentist_ID') is-invalid @enderror" required>
                <option value="">— Select Dentist —</option>
                @foreach($dentists as $d)
                <option value="{{ $d->Staff_ID }}" {{ old('Dentist_ID')==$d->Staff_ID?'selected':'' }}>
                    Dr. {{ $d->staff->First_Name }} {{ $d->staff->Last_Name }} — {{ $d->Specialization }}
                </option>
                @endforeach
            </select>
            @error('Dentist_ID')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3"><label class="form-label fw-semibold">Work Date</label>
            <input name="Work_Date" type="date" class="form-control @error('Work_Date') is-invalid @enderror"
                value="{{ old('Work_Date') }}" min="{{ now()->toDateString() }}" required>
            @error('Work_Date')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="row g-3 mb-3">
            <div class="col-6"><label class="form-label fw-semibold">Start Time</label>
                <input name="Start_Time" type="time" class="form-control @error('Start_Time') is-invalid @enderror"
                    value="{{ old('Start_Time') }}" required>
                @error('Start_Time')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-6"><label class="form-label fw-semibold">End Time</label>
                <input name="End_Time" type="time" class="form-control @error('End_Time') is-invalid @enderror"
                    value="{{ old('End_Time') }}" required>
                @error('End_Time')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">Add Slot</button>
            <a href="{{ route('slots.index') }}" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
