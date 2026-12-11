@extends('layouts.app')
@section('title','Add Dentist')
@section('content')
<div class="page-header"><h1><i class="bi bi-person-badge me-2"></i>Add Dentist</h1>
    <p class="text-muted">BR1/BR2: Creates USER (Role=Staff) → STAFF → DENTIST records.</p>
</div>
<div class="card p-4" style="max-width:640px">
    <form method="POST" action="{{ route('dentists.store') }}">@csrf
        <div class="row g-3">
            <div class="col-12"><h6 class="fw-semibold text-muted border-bottom pb-1">Login Account</h6></div>
            <div class="col-6"><label class="form-label">Username</label>
                <input name="Username" class="form-control @error('Username') is-invalid @enderror" value="{{ old('Username') }}" required>
                @error('Username')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-6"><label class="form-label">Password</label>
                <input name="password" type="password" class="form-control" required>
            </div>
            <div class="col-12"><h6 class="fw-semibold text-muted border-bottom pb-1 mt-2">Personal & Employment</h6></div>
            <div class="col-6"><label class="form-label">First Name</label>
                <input name="First_Name" class="form-control" value="{{ old('First_Name') }}" required>
            </div>
            <div class="col-6"><label class="form-label">Last Name</label>
                <input name="Last_Name" class="form-control" value="{{ old('Last_Name') }}" required>
            </div>
            <div class="col-6"><label class="form-label">Email</label>
                <input name="Email" type="email" class="form-control" value="{{ old('Email') }}">
            </div>
            <div class="col-6"><label class="form-label">Hire Date</label>
                <input name="Hire_Date" type="date" class="form-control" value="{{ old('Hire_Date') }}" required>
            </div>
            <div class="col-6"><label class="form-label">Salary (PKR)</label>
                <input name="Salary" type="number" step="0.01" class="form-control" value="{{ old('Salary') }}" required>
            </div>
            <div class="col-12"><h6 class="fw-semibold text-muted border-bottom pb-1 mt-2">Dentist Details (BR13)</h6></div>
            <div class="col-6"><label class="form-label">License Number</label>
                <input name="License_Number" class="form-control @error('License_Number') is-invalid @enderror" value="{{ old('License_Number') }}" required>
                @error('License_Number')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-6"><label class="form-label">Specialization</label>
                <select name="Specialization" class="form-select" required>
                    <option value="">— Select —</option>
                    @foreach(\App\Models\Dentist::SPECIALIZATIONS as $s)
                    <option value="{{ $s }}" {{ old('Specialization')==$s?'selected':'' }}>{{ $s }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6"><label class="form-label">Experience (Years)</label>
                <input name="Experience_Years" type="number" min="0" class="form-control" value="{{ old('Experience_Years',0) }}" required>
            </div>
            <div class="col-6"><label class="form-label">Status</label>
                <select name="Status" class="form-select" required>
                    @foreach(\App\Models\Dentist::STATUSES as $s)
                    <option value="{{ $s }}" {{ old('Status','Active')==$s?'selected':'' }}>{{ $s }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12"><label class="form-label">Notes</label>
                <textarea name="Notes" class="form-control" rows="2">{{ old('Notes') }}</textarea>
            </div>
        </div>
        <div class="mt-4 d-flex gap-2">
            <button type="submit" class="btn btn-primary">Save Dentist</button>
            <a href="{{ route('dentists.index') }}" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
