@extends('layouts.app')
@section('title', 'Book Appointment')
@section('content')
<div class="container py-5">
    <div class="card p-4 shadow-sm" style="max-width: 600px; margin: auto;">
        <h4 class="fw-bold mb-3"><i class="bi bi-calendar-plus me-2"></i>Book Appointment</h4>
        
        <form id="bookingForm" action="{{ route('appointments.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label fw-semibold">Patient</label>
                <input type="text" class="form-control" value="{{ Auth::user()->Username }}" disabled>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Dentist</label>
                <select name="dentist_id" id="dentist_select" class="form-select" required>
                    <option value="">Select a dentist</option>
                    @foreach($dentists as $dentist)
                        <option value="{{ $dentist->Staff_ID }}">Dr. {{ $dentist->staff->First_Name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Available Slot</label>
                <select name="slot_id" id="slot_select" class="form-select" required>
                    <option value="">— Select a dentist first —</option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary w-100">Confirm Booking</button>
        </form>
    </div>
</div>

<script>
    // JavaScript to handle dynamic slot loading
    document.getElementById('dentist_select').addEventListener('change', function() {
        let dentistId = this.value;
        let slotSelect = document.getElementById('slot_select');
        
        if(!dentistId) return;

        // AJAX call to fetch slots (Ensure this route exists in web.php)
        fetch(`/get-slots/${dentistId}`)
            .then(response => response.json())
            .then(data => {
                slotSelect.innerHTML = '<option value="">Select a slot</option>';
                data.forEach(slot => {
                    slotSelect.innerHTML += `<option value="${slot.id}">${slot.time}</option>`;
                });
            });
    });
</script>
@endsection