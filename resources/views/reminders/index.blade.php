@extends('layouts.app')
@section('title','Reminders')
@section('content')

<div class="page-header">
    <div>
        <h1><i class="bi bi-bell me-2 text-primary"></i>Reminders</h1>
        <p class="text-muted">Manage appointment reminders sent to patients</p>
    </div>
    <a href="{{ route('reminders.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle me-1"></i>Schedule Reminder
    </a>
</div>

<div class="card">
    <div class="card-header-styled">
        <span><i class="bi bi-list-ul me-2"></i>All Reminders</span>
        <span class="text-muted" style="font-size:.8rem;font-weight:400;">{{ $reminders->total() }} total</span>
    </div>
    <div class="table-responsive">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Appointment</th>
                    <th>Patient</th>
                    <th>Type</th>
                    <th>Scheduled For</th>
                    <th>Sent At</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            @forelse($reminders as $r)
                <tr>
                    <td class="text-muted" style="font-size:.8rem;">{{ $r->Reminder_ID }}</td>
                    <td>
                        <a href="{{ route('appointments.show', $r->Appointment_ID) }}" class="fw-semibold text-decoration-none">
                            #{{ $r->Appointment_ID }}
                        </a>
                    </td>
                    <td>
                        <div class="fw-500">{{ $r->appointment->patient->First_Name }} {{ $r->appointment->patient->Last_Name }}</div>
                    </td>
                    <td>
                        @if($r->Reminder_Type === 'SMS')
                            <span class="badge" style="background:#ede9fe;color:#6d28d9;"><i class="bi bi-chat-dots me-1"></i>SMS</span>
                        @else
                            <span class="badge" style="background:#dbeafe;color:#1d4ed8;"><i class="bi bi-envelope me-1"></i>Email</span>
                        @endif
                    </td>
                    <td style="font-size:.84rem;">{{ $r->Schedule_Time->format('d M Y, H:i') }}</td>
                    <td style="font-size:.84rem;">{{ $r->Sent_Time ? $r->Sent_Time->format('d M Y, H:i') : '—' }}</td>
                    <td>
                        @if($r->Delivery_Status === 'Sent')
                            <span class="badge badge-sent"><i class="bi bi-check-circle me-1"></i>Sent</span>
                        @elseif($r->Delivery_Status === 'Failed')
                            <span class="badge badge-failed"><i class="bi bi-x-circle me-1"></i>Failed</span>
                        @else
                            <span class="badge badge-pending"><i class="bi bi-clock me-1"></i>Pending</span>
                        @endif
                    </td>
                    <td>
                        <div class="d-flex gap-1 flex-wrap">
                            @if($r->Delivery_Status === 'Pending')
                                <form method="POST" action="{{ route('reminders.update', $r) }}">@csrf @method('PATCH')
                                    <input type="hidden" name="Delivery_Status" value="Sent">
                                    <button class="btn btn-sm" style="background:#d1fae5;color:#065f46;border:none;" title="Mark as Sent">
                                        <i class="bi bi-check-lg"></i>
                                    </button>
                                </form>
                                <form method="POST" action="{{ route('reminders.update', $r) }}">@csrf @method('PATCH')
                                    <input type="hidden" name="Delivery_Status" value="Failed">
                                    <button class="btn btn-sm" style="background:#fee2e2;color:#991b1b;border:none;" title="Mark as Failed">
                                        <i class="bi bi-x-lg"></i>
                                    </button>
                                </form>
                            @endif
                            <form method="POST" action="{{ route('reminders.destroy', $r) }}" onsubmit="return confirm('Delete this reminder?')">@csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-secondary" title="Delete">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center py-5 text-muted">
                        <i class="bi bi-bell-slash" style="font-size:2rem;display:block;margin-bottom:.5rem;"></i>
                        No reminders scheduled yet.
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if($reminders->hasPages())
        <div class="card-footer bg-white" style="border-top:1px solid #f1f5f9;">
            {{ $reminders->links() }}
        </div>
    @endif
</div>
@endsection
