@extends('layouts.app')
@section('title','Add Admin Staff')
@section('content')
<div class="page-header"><h1><i class="bi bi-person-gear me-2"></i>Add Administrative Staff</h1>
    <p class="text-muted">BR1/BR2: Creates USER (Role=Staff) → STAFF → ADMINISTRATIVE_STAFF records.</p>
</div>
<div class="card p-4" style="max-width:600px">
    <form method="POST" action="{{ route('admin-staff.store') }}">@csrf
        <div class="row g-3">
            <div class="col-6"><label class="form-label">Username</label>
                <input name="Username" class="form-control @error('Username') is-invalid @enderror" value="{{ old('Username') }}" required>
                @error('Username')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-6"><label class="form-label">Password</label>
                <input name="password" type="password" class="form-control" required>
            </div>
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
            <div class="col-6"><label class="form-label">Job Title</label>
                <input name="Job_Title" class="form-control" value="{{ old('Job_Title') }}" required>
            </div>
            <div class="col-6"><label class="form-label">Shift Type</label>
                <select name="Shift_Type" class="form-select" required>
                    @foreach(\App\Models\AdministrativeStaff::SHIFT_TYPES as $s)
                    <option value="{{ $s }}" {{ old('Shift_Type')==$s?'selected':'' }}>{{ $s }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="mt-4 d-flex gap-2">
            <button type="submit" class="btn btn-primary">Save</button>
            <a href="{{ route('admin-staff.index') }}" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
