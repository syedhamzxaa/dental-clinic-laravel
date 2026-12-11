@extends('layouts.app')
@section('title','Dentists')
@section('content')
<div class="page-header d-flex justify-content-between align-items-center">
    <h1><i class="bi bi-person-badge me-2"></i>Dentists</h1>
    <a href="{{ route('dentists.create') }}" class="btn btn-primary"><i class="bi bi-plus-circle me-1"></i>Add Dentist</a>
</div>
<div class="card">
    <div class="table-responsive"><table class="table table-hover mb-0">
        <thead><tr><th>Name</th><th>Specialization</th><th>License</th><th>Experience</th><th>Status</th><th>Appts</th><th>Actions</th></tr></thead>
        <tbody>@forelse($dentists as $d)
        <tr>
            <td><strong>Dr. {{ $d->staff->First_Name }} {{ $d->staff->Last_Name }}</strong></td>
            <td>{{ $d->Specialization }}</td>
            <td><code>{{ $d->License_Number }}</code></td>
            <td>{{ $d->Experience_Years }} yrs</td>
            <td><span class="badge bg-{{ $d->Status=='Active'?'success':'secondary' }}">{{ $d->Status }}</span></td>
            <td>{{ $d->appointments_count }}</td>
            <td>
                <a href="{{ route('dentists.show',$d) }}" class="btn btn-sm btn-outline-primary">View</a>
                <a href="{{ route('dentists.edit',$d) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
            </td>
        </tr>
        @empty<tr><td colspan="7" class="text-center text-muted py-4">No dentists registered.</td></tr>
        @endforelse</tbody>
    </table></div>
</div>
@endsection
