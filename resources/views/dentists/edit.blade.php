@extends('layouts.app')
@section('title','Edit Dentist')
@section('content')
<div class="page-header"><h1><i class="bi bi-pencil me-2"></i>Edit Dentist</h1></div>
<div class="card p-4" style="max-width:640px">
    <form method="POST" action="{{ route('dentists.update',$dentist) }}">@csrf @method('PUT')
        <div class="row g-3">
            <div class="col-6"><label class="form-label">First Name</label>
                <input name="First_Name" class="form-control" value="{{ old('First_Name',$dentist->staff->First_Name) }}" required>
            </div>
            <div class="col-6"><label class="form-label">Last Name</label>
                <input name="Last_Name" class="form-control" value="{{ old('Last_Name',$dentist->staff->Last_Name) }}" required>
            </div>
            <div class="col-6"><label class="form-label">Email</label>
                <input name="Email" type="email" class="form-control" value="{{ old('Email',$dentist->staff->Email) }}">
            </div>
            <div class="col-6"><label class="form-label">Salary</label>
                <input name="Salary" type="number" step="0.01" class="form-control" value="{{ old('Salary',$dentist->staff->Salary) }}" required>
            </div>
            <div class="col-6"><label class="form-label">License Number</label>
                <input name="License_Number" class="form-control @error('License_Number') is-invalid @enderror" value="{{ old('License_Number',$dentist->License_Number) }}" required>
                @error('License_Number')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-6"><label class="form-label">Specialization</label>
                <select name="Specialization" class="form-select" required>
                    @foreach(\App\Models\Dentist::SPECIALIZATIONS as $s)
                    <option value="{{ $s }}" {{ old('Specialization',$dentist->Specialization)==$s?'selected':'' }}>{{ $s }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6"><label class="form-label">Experience (Yrs)</label>
                <input name="Experience_Years" type="number" min="0" class="form-control" value="{{ old('Experience_Years',$dentist->Experience_Years) }}" required>
            </div>
            <div class="col-6"><label class="form-label">Status</label>
                <select name="Status" class="form-select" required>
                    @foreach(\App\Models\Dentist::STATUSES as $s)
                    <option value="{{ $s }}" {{ old('Status',$dentist->Status)==$s?'selected':'' }}>{{ $s }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12"><label class="form-label">Notes</label>
                <textarea name="Notes" class="form-control" rows="2">{{ old('Notes',$dentist->Notes) }}</textarea>
            </div>
        </div>
        <div class="mt-4 d-flex gap-2">
            <button type="submit" class="btn btn-primary">Update</button>
            <a href="{{ route('dentists.index') }}" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
