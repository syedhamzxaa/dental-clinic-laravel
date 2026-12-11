@extends('layouts.app')
@section('title','Patients')
@section('content')
<div class="page-header d-flex justify-content-between align-items-center">
    <h1><i class="bi bi-people me-2"></i>Patients</h1>
    @if(auth()->user()->isAdminStaff())
    <a href="{{ route('patients.create') }}" class="btn btn-primary"><i class="bi bi-person-plus me-1"></i>Add Patient</a>
    @endif
</div>
<div class="card">
    <div class="table-responsive"><table class="table table-hover mb-0">
        <thead><tr><th>#</th><th>Name</th><th>DOB</th><th>Phone</th><th>Email</th><th>Appointments</th><th>Actions</th></tr></thead>
        <tbody>@forelse($patients as $p)
        <tr>
            <td>{{ $p->Patient_ID }}</td>
            <td><strong>{{ $p->First_Name }} {{ $p->Last_Name }}</strong></td>
            <td>{{ $p->DOB->format('d M Y') }}</td>
            <td>{{ $p->Phone }}</td>
            <td>{{ $p->Email ?? '—' }}</td>
            <td><span class="badge bg-secondary">{{ $p->appointments_count }}</span></td>
            <td>
                <a href="{{ route('patients.show',$p) }}" class="btn btn-sm btn-outline-primary">View</a>
                @if(auth()->user()->isAdminStaff())
                <a href="{{ route('patients.edit',$p) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                @if(!$p->appointments_count)
                <form method="POST" action="{{ route('patients.destroy',$p) }}" class="d-inline" onsubmit="return confirm('Delete this patient?')">@csrf @method('DELETE')
                    <button class="btn btn-sm btn-outline-danger">Delete</button>
                </form>
                @endif
                @endif
            </td>
        </tr>
        @empty<tr><td colspan="7" class="text-center text-muted py-4">No patients found.</td></tr>
        @endforelse</tbody>
    </table></div>
    <div class="card-footer">{{ $patients->links() }}</div>
</div>
@endsection
