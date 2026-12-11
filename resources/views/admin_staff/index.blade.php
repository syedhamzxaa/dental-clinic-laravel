@extends('layouts.app')
@section('title','Administrative Staff')
@section('content')
<div class="page-header d-flex justify-content-between align-items-center">
    <h1><i class="bi bi-person-gear me-2"></i>Administrative Staff</h1>
    <a href="{{ route('admin-staff.create') }}" class="btn btn-primary"><i class="bi bi-plus-circle me-1"></i>Add Staff</a>
</div>
<div class="card">
    <div class="table-responsive"><table class="table table-hover mb-0">
        <thead><tr><th>Name</th><th>Job Title</th><th>Shift</th><th>Email</th><th>Hired</th><th>Salary</th><th>Actions</th></tr></thead>
        <tbody>@forelse($staffMembers as $s)
        <tr>
            <td><strong>{{ $s->staff->First_Name }} {{ $s->staff->Last_Name }}</strong></td>
            <td>{{ $s->Job_Title }}</td>
            <td><span class="badge bg-secondary">{{ $s->Shift_Type }}</span></td>
            <td>{{ $s->staff->Email ?? '—' }}</td>
            <td>{{ $s->staff->Hire_Date->format('d M Y') }}</td>
            <td>PKR {{ number_format($s->staff->Salary,0) }}</td>
            <td>
                <a href="{{ route('admin-staff.edit',$s) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                <form method="POST" action="{{ route('admin-staff.destroy',$s) }}" class="d-inline" onsubmit="return confirm('Remove this staff member?')">@csrf @method('DELETE')
                    <button class="btn btn-sm btn-outline-danger">Delete</button>
                </form>
            </td>
        </tr>
        @empty<tr><td colspan="7" class="text-center text-muted py-4">No administrative staff found.</td></tr>
        @endforelse</tbody>
    </table></div>
</div>
@endsection
