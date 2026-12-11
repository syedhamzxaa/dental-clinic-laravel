@extends('layouts.app')
@section('title','Edit Admin Staff')
@section('content')
<div class="page-header"><h1><i class="bi bi-pencil me-2"></i>Edit Admin Staff</h1></div>
<div class="card p-4" style="max-width:600px">
    <form method="POST" action="{{ route('admin-staff.update',$staff) }}">@csrf @method('PUT')
        <div class="row g-3">
            <div class="col-6"><label class="form-label">First Name</label>
                <input name="First_Name" class="form-control" value="{{ old('First_Name',$staff->staff->First_Name) }}" required>
            </div>
            <div class="col-6"><label class="form-label">Last Name</label>
                <input name="Last_Name" class="form-control" value="{{ old('Last_Name',$staff->staff->Last_Name) }}" required>
            </div>
            <div class="col-6"><label class="form-label">Email</label>
                <input name="Email" type="email" class="form-control" value="{{ old('Email',$staff->staff->Email) }}">
            </div>
            <div class="col-6"><label class="form-label">Salary</label>
                <input name="Salary" type="number" step="0.01" class="form-control" value="{{ old('Salary',$staff->staff->Salary) }}" required>
            </div>
            <div class="col-6"><label class="form-label">Job Title</label>
                <input name="Job_Title" class="form-control" value="{{ old('Job_Title',$staff->Job_Title) }}" required>
            </div>
            <div class="col-6"><label class="form-label">Shift Type</label>
                <select name="Shift_Type" class="form-select" required>
                    @foreach(\App\Models\AdministrativeStaff::SHIFT_TYPES as $s)
                    <option value="{{ $s }}" {{ old('Shift_Type',$staff->Shift_Type)==$s?'selected':'' }}>{{ $s }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="mt-4 d-flex gap-2">
            <button type="submit" class="btn btn-primary">Update</button>
            <a href="{{ route('admin-staff.index') }}" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
