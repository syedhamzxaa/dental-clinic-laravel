@extends('layouts.app')
@section('title','Edit Treatment Plan')
@section('content')
<div class="page-header"><h1><i class="bi bi-pencil me-2"></i>Edit Treatment Plan #{{ $treatmentPlan->Plan_ID }}</h1></div>
<div class="card p-4" style="max-width:540px">
    <form method="POST" action="{{ route('treatment-plans.update',$treatmentPlan) }}">@csrf @method('PATCH')
        <div class="mb-3"><label class="form-label fw-semibold">Diagnosis</label>
            <textarea name="Diagnosis" class="form-control" rows="3" required>{{ old('Diagnosis',$treatmentPlan->Diagnosis) }}</textarea>
        </div>
        <div class="mb-4"><label class="form-label fw-semibold">Status</label>
            <select name="Status" class="form-select" required>
                @foreach(\App\Models\TreatmentPlan::STATUSES as $s)
                <option value="{{ $s }}" {{ old('Status',$treatmentPlan->Status)===$s?'selected':'' }}>{{ $s }}</option>
                @endforeach
            </select>
        </div>
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">Update</button>
            <a href="{{ route('medical-records.show',$treatmentPlan->Record_ID) }}" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
