@extends('layouts.app')
@section('title','Register')
@section('content')
<div style="min-height:100vh;display:flex;align-items:center;justify-content:center;padding:2.5rem 1.5rem;position:relative;z-index:2;">
    <div style="width:100%;max-width:500px;">

        <div class="text-center mb-4">
            <div style="width:60px;height:60px;background:linear-gradient(135deg,#2563eb,#3b82f6);border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:1.6rem;color:#fff;margin:0 auto .75rem;box-shadow:0 8px 32px 0 rgba(37,99,235,0.15);">
                <i class="bi bi-person-plus"></i>
            </div>
            <h4 style="color:#0f172a;font-weight:700;margin:0;letter-spacing:-0.01em;">Create Account</h4>
            <p style="color:#64748b;font-size:.83rem;margin:.2rem 0 0;">Dental Clinic — Group 9</p>
        </div>

        <div style="background:rgba(255, 255, 255, 0.75);backdrop-filter:blur(12px);-webkit-backdrop-filter:blur(12px);border:1px solid rgba(255, 255, 255, 0.5);border-radius:12px;padding:2.25rem 2rem;box-shadow:0 8px 32px 0 rgba(31, 38, 135, 0.035);">

            @if($errors->any())
                <div style="background:rgba(239,68,68,0.08);border:1px solid rgba(239,68,68,0.15);border-radius:8px;padding:.65rem .85rem;margin-bottom:1.25rem;font-size:.83rem;color:#ef4444;">
                    <strong>Please fix:</strong>
                    <ul class="mb-0 mt-1 ps-3">
                        @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('register.post') }}">@csrf
                <div class="row g-3">

                    {{-- Name --}}
                    <div class="col-6">
                        <label style="font-weight:500;font-size:.84rem;color:#475569;margin-bottom:.35rem;display:block;">First Name</label>
                        <input name="First_Name" class="form-control" style="background:rgba(255, 255, 255, 0.6);border-color:#cbd5e1;color:#0f172a;" value="{{ old('First_Name') }}" required>
                    </div>
                    <div class="col-6">
                        <label style="font-weight:500;font-size:.84rem;color:#475569;margin-bottom:.35rem;display:block;">Last Name</label>
                        <input name="Last_Name" class="form-control" style="background:rgba(255, 255, 255, 0.6);border-color:#cbd5e1;color:#0f172a;" value="{{ old('Last_Name') }}" required>
                    </div>

                    {{-- Username --}}
                    <div class="col-12">
                        <label style="font-weight:500;font-size:.84rem;color:#475569;margin-bottom:.35rem;display:block;">Username</label>
                        <input name="Username" class="form-control" style="background:rgba(255, 255, 255, 0.6);border-color:#cbd5e1;color:#0f172a;" value="{{ old('Username') }}" required>
                    </div>

                    {{-- Email --}}
                    <div class="col-12">
                        <label style="font-weight:500;font-size:.84rem;color:#475569;margin-bottom:.35rem;display:block;">Email</label>
                        <input name="Email" type="email" class="form-control" style="background:rgba(255, 255, 255, 0.6);border-color:#cbd5e1;color:#0f172a;" value="{{ old('Email') }}">
                    </div>

                    {{-- Role --}}
                    <div class="col-12">
                        <label style="font-weight:500;font-size:.84rem;color:#475569;margin-bottom:.35rem;display:block;">Register As</label>
                        <select name="role" id="role" class="form-select" style="background:rgba(255, 255, 255, 0.6);border-color:#cbd5e1;color:#0f172a;" onchange="toggleRole(this.value)" required>
                            <option value="">— Select role —</option>
                            <option value="Patient" {{ old('role')=='Patient'?'selected':'' }}>Patient</option>
                            <option value="Staff"   {{ old('role')=='Staff'  ?'selected':'' }}>Clinic Staff</option>
                        </select>
                        <div class="form-text" style="color:#94a3b8;">Clinic employees pick their exact role (Dentist or Administrative Staff) below.</div>
                    </div>

                    {{-- ── PATIENT FIELDS ── --}}
                    <div id="patient-fields" class="col-12" style="display:none;">
                        <div class="row g-2">
                            <div class="col-12">
                                <label style="font-weight:500;font-size:.84rem;color:#475569;margin-bottom:.35rem;display:block;">Date of Birth</label>
                                <input name="DOB" type="date" class="form-control" style="background:rgba(255, 255, 255, 0.6);border-color:#cbd5e1;color:#0f172a;" value="{{ old('DOB') }}" id="patient-dob">
                            </div>
                            <div class="col-12">
                                <label style="font-weight:500;font-size:.84rem;color:#475569;margin-bottom:.35rem;display:block;">Phone <span style="color:#ef4444;">*</span></label>
                                <input name="Phone" class="form-control" style="background:rgba(255, 255, 255, 0.6);border-color:#cbd5e1;color:#0f172a;" placeholder="03XX-XXXXXXX" value="{{ old('Phone') }}" id="patient-phone">
                            </div>
                            <div class="col-12">
                                <label style="font-weight:500;font-size:.84rem;color:#475569;margin-bottom:.35rem;display:block;">Emergency Contact <span style="color:#ef4444;">*</span></label>
                                <input name="Emergency_Contact" class="form-control" style="background:rgba(255, 255, 255, 0.6);border-color:#cbd5e1;color:#0f172a;" placeholder="Name and number" value="{{ old('Emergency_Contact') }}" id="patient-emergency">
                            </div>
                        </div>
                    </div>

                    {{-- ── STAFF TYPE ── --}}
                    <div id="staff-type-wrap" class="col-12" style="display:none;">
                        <label style="font-weight:500;font-size:.84rem;color:#475569;margin-bottom:.35rem;display:block;">Staff Type</label>
                        <select name="staff_type" id="staff_type" class="form-select" style="background:rgba(255, 255, 255, 0.6);border-color:#cbd5e1;color:#0f172a;" onchange="toggleStaffType(this.value)">
                            <option value="">— Select type —</option>
                            <option value="Dentist" {{ old('staff_type')=='Dentist'?'selected':'' }}>Dentist</option>
                            <option value="Admin"   {{ old('staff_type')=='Admin'  ?'selected':'' }}>Administrative Staff</option>
                        </select>
                    </div>

                    {{-- ── DENTIST FIELDS ── --}}
                    <div id="dentist-fields" class="col-12" style="display:none;">
                        <div class="row g-2">
                            <div class="col-12">
                                <label style="font-weight:500;font-size:.84rem;color:#475569;margin-bottom:.35rem;display:block;">License Number</label>
                                <input name="License_Number" class="form-control" style="background:rgba(255, 255, 255, 0.6);border-color:#cbd5e1;color:#0f172a;" placeholder="e.g. LIC-2024-001" value="{{ old('License_Number') }}">
                            </div>
                            <div class="col-12">
                                <label style="font-weight:500;font-size:.84rem;color:#475569;margin-bottom:.35rem;display:block;">Specialization</label>
                                <input name="Specialization" class="form-control" style="background:rgba(255, 255, 255, 0.6);border-color:#cbd5e1;color:#0f172a;" placeholder="e.g. Orthodontics" value="{{ old('Specialization') }}">
                            </div>
                            <div class="col-12">
                                <label style="font-weight:500;font-size:.84rem;color:#475569;margin-bottom:.35rem;display:block;">Years of Experience</label>
                                <input name="Experience_Years" type="number" min="0" class="form-control" style="background:rgba(255, 255, 255, 0.6);border-color:#cbd5e1;color:#0f172a;" placeholder="0" value="{{ old('Experience_Years', 0) }}">
                            </div>
                        </div>
                    </div>

                    {{-- ── ADMIN STAFF FIELDS ── --}}
                    <div id="adminstaff-fields" class="col-12" style="display:none;">
                        <div class="row g-2">
                            <div class="col-12">
                                <label style="font-weight:500;font-size:.84rem;color:#475569;margin-bottom:.35rem;display:block;">Shift Type</label>
                                <select name="Shift_Type" class="form-select" style="background:rgba(255, 255, 255, 0.6);border-color:#cbd5e1;color:#0f172a;">
                                    <option value="">— Select shift —</option>
                                    <option value="Morning" {{ old('Shift_Type')=='Morning'?'selected':'' }}>Morning</option>
                                    <option value="Evening" {{ old('Shift_Type')=='Evening'?'selected':'' }}>Evening</option>
                                    <option value="Night"   {{ old('Shift_Type')=='Night'  ?'selected':'' }}>Night</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label style="font-weight:500;font-size:.84rem;color:#475569;margin-bottom:.35rem;display:block;">Job Title</label>
                                <input name="Job_Title" class="form-control" style="background:rgba(255, 255, 255, 0.6);border-color:#cbd5e1;color:#0f172a;" placeholder="e.g. Receptionist" value="{{ old('Job_Title') }}">
                            </div>
                        </div>
                    </div>

                    {{-- Password --}}
                    <div class="col-6">
                        <label style="font-weight:500;font-size:.84rem;color:#475569;margin-bottom:.35rem;display:block;">Password</label>
                        <input name="password" type="password" class="form-control" style="background:rgba(255, 255, 255, 0.6);border-color:#cbd5e1;color:#0f172a;" required>
                    </div>
                    <div class="col-6">
                        <label style="font-weight:500;font-size:.84rem;color:#475569;margin-bottom:.35rem;display:block;">Confirm Password</label>
                        <input name="password_confirmation" type="password" class="form-control" style="background:rgba(255, 255, 255, 0.6);border-color:#cbd5e1;color:#0f172a;" required>
                    </div>

                </div>

                <button type="submit" class="btn w-100 fw-semibold mt-3 py-2" style="background:linear-gradient(135deg,#2563eb,#1d4ed8);border:none;border-radius:8px;color:#fff;box-shadow:0 3px 10px rgba(37,99,235,0.2);transition:all .2s ease;">
                    <i class="bi bi-person-check me-2"></i>Create Account
                </button>
            </form>

            <hr style="border-color:rgba(255, 255, 255, 0.5);margin:1.2rem 0;opacity:0.8;">
            <p class="text-center mb-0" style="font-size:.84rem;color:#475569;">
                Already have an account? <a href="{{ route('login') }}" class="fw-semibold text-decoration-none" style="color:#2563eb;">Sign in</a>
            </p>
        </div>
    </div>
</div>

<script>
function toggleRole(role) {
    document.getElementById('patient-fields').style.display    = (role === 'Patient') ? 'block' : 'none';
    document.getElementById('staff-type-wrap').style.display   = (role === 'Staff')   ? 'block' : 'none';

    const isPatient = (role === 'Patient');
    document.getElementById('patient-phone').required = isPatient;
    document.getElementById('patient-emergency').required = isPatient;

    if (role !== 'Staff') {
        document.getElementById('dentist-fields').style.display    = 'none';
        document.getElementById('adminstaff-fields').style.display = 'none';
    }
}

function toggleStaffType(type) {
    document.getElementById('dentist-fields').style.display    = (type === 'Dentist') ? 'block' : 'none';
    document.getElementById('adminstaff-fields').style.display = (type === 'Admin')   ? 'block' : 'none';
}

window.onload = function() {
    const role      = document.getElementById('role').value;
    const staffType = document.getElementById('staff_type').value;
    if (role)      toggleRole(role);
    if (staffType) toggleStaffType(staffType);
};
</script>
@endsection
