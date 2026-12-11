@extends('layouts.app')
@section('title','Edit Medical Record')
@section('content')
<div class="page-header"><h1><i class="bi bi-pencil me-2"></i>Edit Medical Record #{{ $medicalRecord->Record_ID }}</h1></div>
<div class="card p-4" style="max-width:560px">
    <form method="POST" action="{{ route('medical-records.update',$medicalRecord) }}">@csrf @method('PATCH')
        <div class="mb-3"><label class="form-label fw-semibold">Visit Date</label>
            <input name="Visit_Date" type="date" class="form-control"
                value="{{ old('Visit_Date',$medicalRecord->Visit_Date->format('Y-m-d')) }}" required>
        </div>
        <div class="mb-3"><label class="form-label fw-semibold">Clinical Notes</label>
            <textarea name="Clinical_Notes" class="form-control" rows="4">{{ old('Clinical_Notes',$medicalRecord->Clinical_Notes) }}</textarea>
        </div>
        <div class="mb-4"><label class="form-label fw-semibold">X-Ray References</label>
            <input name="X_File_References" class="form-control"
                value="{{ old('X_File_References',$medicalRecord->X_File_References) }}">
        </div>
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">Update</button>
            <a href="{{ route('medical-records.show',$medicalRecord) }}" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
