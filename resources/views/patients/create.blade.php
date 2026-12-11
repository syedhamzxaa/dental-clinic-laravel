@extends('layouts.app')
@section('title','Add Patient')
@section('content')
<div class="page-header"><h1><i class="bi bi-person-plus me-2"></i>Add Patient</h1></div>
<div class="card p-4" style="max-width:600px">
    <form method="POST" action="{{ route('patients.store') }}">@csrf
        <div class="row g-3">
            <div class="col-12"><h6 class="text-muted fw-semibold border-bottom pb-1">Account</h6></div>
            <div class="col-6"><label class="form-label">Username</label>
                <input name="Username" class="form-control @error('Username') is-invalid @enderror" value="{{ old('Username') }}" required>
                @error('Username')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-6"><label class="form-label">Password</label>
                <input name="password" type="password" class="form-control" required>
            </div>
            <div class="col-12"><h6 class="text-muted fw-semibold border-bottom pb-1 mt-2">Personal Info</h6></div>
            <div class="col-6"><label class="form-label">First Name</label>
                <input name="First_Name" class="form-control @error('First_Name') is-invalid @enderror" value="{{ old('First_Name') }}" required>
            </div>
            <div class="col-6"><label class="form-label">Last Name</label>
                <input name="Last_Name" class="form-control @error('Last_Name') is-invalid @enderror" value="{{ old('Last_Name') }}" required>
            </div>
            <div class="col-6"><label class="form-label">Date of Birth</label>
                <input name="DOB" type="date" class="form-control @error('DOB') is-invalid @enderror" value="{{ old('DOB') }}" required>
            </div>
            <div class="col-6"><label class="form-label">Phone</label>
                <input name="Phone" class="form-control" value="{{ old('Phone') }}" required>
            </div>
            <div class="col-12"><label class="form-label">Email (optional)</label>
                <input name="Email" type="email" class="form-control" value="{{ old('Email') }}">
            </div>
            <div class="col-12"><label class="form-label">Emergency Contact <span class="text-danger">*</span></label>
                <input name="Emergency_Contact" class="form-control @error('Emergency_Contact') is-invalid @enderror" value="{{ old('Emergency_Contact') }}" placeholder="Name – Phone" required>
                <div class="form-text text-muted">BR14: Mandatory for all patients.</div>
            </div>
        </div>
        <div class="mt-4 d-flex gap-2">
            <button type="submit" class="btn btn-primary">Save Patient</button>
            <a href="{{ route('patients.index') }}" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
