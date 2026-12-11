@extends('layouts.app')
@section('title','Schedule Reminder')
@section('content')

<div class="page-header">
    <div>
        <h1><i class="bi bi-bell-plus me-2 text-primary"></i>Schedule Reminder</h1>
        <p class="text-muted">BR7: Reminder must be scheduled <strong>before</strong> the appointment date/time.</p>
    </div>
    <a href="{{ route('reminders.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i>Back
    </a>
</div>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="card p-4">
            <form method="POST" action="{{ route('reminders.store') }}">@csrf
                <div class="mb-3">
                    <label class="form-label">Appointment</label>
                    <select name="Appointment_ID" class="form-select @error('Appointment_ID') is-invalid @enderror" required>
                        <option value="">— Select appointment —</option>
                        @if($selectedAppt)
                            <option value="{{ $selectedAppt->Appointment_ID }}" selected>
                                #{{ $selectedAppt->Appointment_ID }} — {{ $selectedAppt->patient->First_Name }} {{ $selectedAppt->patient->Last_Name }}
                                ({{ $selectedAppt->Appt_Date->format('d M Y') }})
                            </option>
                        @else
                            @foreach($appointments as $a)
                            <option value="{{ $a->Appointment_ID }}" {{ old('Appointment_ID') == $a->Appointment_ID ? 'selected' : '' }}>
                                #{{ $a->Appointment_ID }} — {{ $a->patient->First_Name }} {{ $a->patient->Last_Name }}
                                ({{ $a->Appt_Date->format('d M Y') }})
                            </option>
                            @endforeach
                        @endif
                    </select>
                    @error('Appointment_ID')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Reminder Type</label>
                    <div class="d-flex gap-3">
                        @foreach(\App\Models\Reminder::TYPES as $t)
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="Reminder_Type"
                                id="type_{{ $t }}" value="{{ $t }}"
                                {{ old('Reminder_Type', 'SMS') === $t ? 'checked' : '' }}>
                            <label class="form-check-label" for="type_{{ $t }}">
                                @if($t === 'SMS') <i class="bi bi-chat-dots me-1"></i> @else <i class="bi bi-envelope me-1"></i> @endif
                                {{ $t }}
                            </label>
                        </div>
                        @endforeach
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label">Schedule Date &amp; Time</label>
                    <input name="Schedule_Time" type="datetime-local"
                        class="form-control @error('Schedule_Time') is-invalid @enderror"
                        value="{{ old('Schedule_Time') }}" required>
                    <div class="form-text"><i class="bi bi-info-circle me-1"></i>Must be before the appointment time</div>
                    @error('Schedule_Time')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="bi bi-bell-plus me-1"></i>Schedule
                    </button>
                    <a href="{{ route('reminders.index') }}" class="btn btn-outline-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card p-4" style="background:#f8fafc;">
            <h6 class="fw-semibold mb-3"><i class="bi bi-info-circle text-primary me-2"></i>How reminders work</h6>
            <ul class="mb-0" style="font-size:.84rem;color:#475569;padding-left:1.2rem;line-height:2;">
                <li>Set a reminder time <strong>before</strong> the appointment</li>
                <li>Choose SMS for phone or Email for inbox delivery</li>
                <li>Status starts as <strong>Pending</strong></li>
                <li>Admin manually marks as <strong>Sent</strong> or <strong>Failed</strong></li>
            </ul>
        </div>
    </div>
</div>
@endsection
