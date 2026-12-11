@extends('layouts.app')
@section('title','Book Appointment')
@section('content')
<div class="page-header">
    <h1><i class="bi bi-calendar-plus me-2"></i>Book Appointment</h1>
    <p class="text-muted">Select a dentist, then choose an available slot.</p>
</div>
<div class="card p-4" style="max-width:560px">
    <form method="POST" action="{{ route('appointments.store') }}" id="bookForm">
        @csrf
        
        {{-- Patient Selection: only admin staff book on behalf of a patient --}}
        @if(auth()->user()->isAdminStaff())
        <div class="mb-3">
            <label class="form-label fw-semibold">Patient</label>
            <select name="Patient_ID" class="form-select @error('Patient_ID') is-invalid @enderror" required>
                <option value="">— Select Patient —</option>
                @foreach($patients as $p)
                <option value="{{ $p->Patient_ID }}" {{ old('Patient_ID') == $p->Patient_ID ? 'selected' : '' }}>
                    {{ $p->First_Name ?? 'Unknown' }} {{ $p->Last_Name ?? '' }} ({{ $p->Phone ?? 'N/A' }})
                </option>
                @endforeach
            </select>
            @error('Patient_ID')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        @endif

        {{-- Dentist Selection --}}
        <div class="mb-3">
            <label class="form-label fw-semibold">Dentist</label>
            <select name="Dentist_ID" id="dentistSelect" class="form-select @error('Dentist_ID') is-invalid @enderror" required>
    <option value="">— Select Dentist —</option>
    @foreach($dentists as $d)
    <option value="{{ $d->Staff_ID }}" {{ (old('Dentist_ID', $selectedDentistId) == $d->Staff_ID) ? 'selected' : '' }}>
        Dr. {{ $d->First_Name ?? 'Unknown' }} {{ $d->Last_Name ?? '' }} — {{ $d->Specialization ?? 'General' }}
    </option>
    @endforeach
</select>
            @error('Dentist_ID')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        {{-- Available Slot --}}
        <div class="mb-3">
            <label class="form-label fw-semibold">Available Slot</label>
            <select name="Slot_ID" id="slotSelect" class="form-select @error('Slot_ID') is-invalid @enderror" required>
                <option value="">— Select a dentist first —</option>
                @foreach($slots as $slot)
                <option value="{{ $slot->Slot_ID }}" {{ old('Slot_ID') == $slot->Slot_ID ? 'selected' : '' }}>
                    {{ \Carbon\Carbon::parse($slot->Work_Date)->format('d M Y') }} &nbsp; {{ $slot->Start_Time }}–{{ $slot->End_Time }}
                </option>
                @endforeach
            </select>
            @error('Slot_ID')<div class="invalid-feedback">{{ $message }}</div>@enderror
            <div id="slotLoading" class="text-muted small mt-1 d-none"><i class="bi bi-arrow-repeat"></i> Loading slots…</div>
            <div id="slotNone" class="text-warning small mt-1 d-none">No open slots available for this dentist.</div>
        </div>

        <div class="mb-4">
            <label class="form-label fw-semibold">Notes (optional)</label>
            <textarea name="Notes" class="form-control" rows="2">{{ old('Notes') }}</textarea>
        </div>
        
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">Confirm Booking</button>
            <a href="{{ route('appointments.index') }}" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
document.getElementById('dentistSelect').addEventListener('change', function() {
    const dentistId = this.value;
    const slotSelect = document.getElementById('slotSelect');
    const loading = document.getElementById('slotLoading');
    const none = document.getElementById('slotNone');

    // Reset UI
    slotSelect.innerHTML = '<option value="">— Choose a slot —</option>';
    none.classList.add('d-none');

    if (!dentistId) return;

    loading.classList.remove('d-none');

    fetch('{{ url('/slots/available') }}/' + dentistId, { 
        headers: {'X-Requested-With': 'XMLHttpRequest'}
    })
    .then(response => {
        if (!response.ok) throw new Error('Network response was not ok');
        return response.json();
    })
    .then(slots => {
        loading.classList.add('d-none');
        if (slots.length === 0) {
            none.classList.remove('d-none');
        } else {
            slots.forEach(slot => {
                const date = new Date(slot.Work_Date).toLocaleDateString('en-GB', {day:'2-digit',month:'short',year:'numeric'});
                const opt = document.createElement('option');
                opt.value = slot.Slot_ID;
                opt.textContent = `${date} | ${slot.Start_Time} – ${slot.End_Time}`;
                slotSelect.appendChild(opt);
            });
        }
    })
    .catch(error => {
        loading.classList.add('d-none');
        console.error('Fetch error:', error); // Check console if this logs
        slotSelect.innerHTML = '<option value="">Error loading slots</option>';
    });
});
</script>
@endpush