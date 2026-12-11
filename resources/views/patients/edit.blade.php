@extends('layouts.app')
@section('title','Edit Patient')
@section('content')
<div class="page-header"><h1><i class="bi bi-person-pencil me-2"></i>Edit Patient</h1></div>
<div class="card p-4" style="max-width:600px">
    <form method="POST" action="{{ route('patients.update',$patient) }}">@csrf @method('PUT')
        <div class="row g-3">
            <div class="col-6"><label class="form-label">First Name</label>
                <input name="First_Name" class="form-control" value="{{ old('First_Name',$patient->First_Name) }}" required>
            </div>
            <div class="col-6"><label class="form-label">Last Name</label>
                <input name="Last_Name" class="form-control" value="{{ old('Last_Name',$patient->Last_Name) }}" required>
            </div>
            <div class="col-6"><label class="form-label">Date of Birth</label>
                <input name="DOB" type="date" class="form-control" value="{{ old('DOB',$patient->DOB->format('Y-m-d')) }}" required>
            </div>
            <div class="col-6"><label class="form-label">Phone</label>
                <input name="Phone" class="form-control" value="{{ old('Phone',$patient->Phone) }}" required>
            </div>
            <div class="col-12"><label class="form-label">Email</label>
                <input name="Email" type="email" class="form-control" value="{{ old('Email',$patient->Email) }}">
            </div>
            <div class="col-12"><label class="form-label">Emergency Contact <span class="text-danger">*</span></label>
                <input name="Emergency_Contact" class="form-control" value="{{ old('Emergency_Contact',$patient->Emergency_Contact) }}" required>
            </div>
        </div>
        <div class="mt-4 d-flex gap-2">
            <button type="submit" class="btn btn-primary">Update</button>
            <a href="{{ route('patients.index') }}" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
