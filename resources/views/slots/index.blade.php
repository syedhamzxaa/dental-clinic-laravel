@extends('layouts.app')
@section('title','Availability Slots')
@section('content')
<div class="page-header d-flex justify-content-between align-items-center">
    <h1><i class="bi bi-clock me-2"></i>Availability Slots</h1>
    <a href="{{ route('slots.create') }}" class="btn btn-primary"><i class="bi bi-plus-circle me-1"></i>Add Slot</a>
</div>
<div class="card mb-3 p-2">
    <form method="GET" class="row g-2 align-items-end">
        <div class="col-md-3"><label class="form-label small">Dentist</label>
            <select name="dentist_id" class="form-select form-select-sm">
                <option value="">All Dentists</option>
                @foreach($dentists as $d)
                <option value="{{ $d->Staff_ID }}" {{ request('dentist_id')==$d->Staff_ID?'selected':'' }}>
                    Dr. {{ $d->staff->Last_Name }} ({{ $d->Specialization }})
                </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2"><label class="form-label small">Status</label>
            <select name="booked" class="form-select form-select-sm">
                <option value="">All</option>
                <option value="0" {{ request('booked')==='0'?'selected':'' }}>Open</option>
                <option value="1" {{ request('booked')==='1'?'selected':'' }}>Booked</option>
            </select>
        </div>
        <div class="col-auto"><button class="btn btn-sm btn-outline-primary">Filter</button></div>
    </form>
</div>
<div class="card">
    <div class="table-responsive"><table class="table table-hover mb-0">
        <thead><tr><th>#</th><th>Dentist</th><th>Date</th><th>Start</th><th>End</th><th>Status</th><th>Actions</th></tr></thead>
        <tbody>@forelse($slots as $slot)
        <tr>
            <td>{{ $slot->Slot_ID }}</td>
            <td>Dr. {{ $slot->dentist->staff->Last_Name ?? '—' }} <small class="text-muted">({{ $slot->dentist->Specialization }})</small></td>
            <td>{{ $slot->Work_Date->format('d M Y') }}</td>
            <td>{{ $slot->Start_Time }}</td>
            <td>{{ $slot->End_Time }}</td>
            <td>
                @if($slot->Is_Booked)
                    <span class="badge bg-danger">Booked</span>
                @else
                    <span class="badge bg-success">Open</span>
                @endif
            </td>
            <td>
                @if(!$slot->Is_Booked)
                    @if(!auth()->user()->isDentist())
                        <a href="{{ route('appointments.create') }}?dentist_id={{ $slot->Dentist_ID }}" class="btn btn-sm btn-outline-primary">Book</a>
                    @endif
                    <form method="POST" action="{{ route('slots.destroy',$slot) }}" class="d-inline" onsubmit="return confirm('Delete this slot?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger">Delete</button>
                    </form>
                @else
                    <span class="text-muted small">Linked to appt</span>
                @endif
            </td>
        </tr>
        @empty<tr><td colspan="7" class="text-center text-muted py-4">No slots found.</td></tr>
        @endforelse</tbody>
    </table></div>
    <div class="card-footer">{{ $slots->links() }}</div>
</div>
@endsection
