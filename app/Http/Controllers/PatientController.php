<?php

namespace App\Http\Controllers;

use App\Http\Requests\PatientRequest;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class PatientController extends Controller
{
    public function index()
    {
        $patients = Patient::withCount('appointments')
            ->orderBy('Last_Name')
            ->orderBy('First_Name')
            ->paginate(15);

        return view('patients.index', compact('patients'));
    }

    public function create()
    {
        return view('patients.create');
    }

    /**
     * BR1/BR14: every new patient requires a USER (Role=Patient) record
     * plus a mandatory Emergency_Contact.
     */
    public function store(PatientRequest $request)
    {
        $user = User::create([
            'Username' => $request->Username,
            'Password_Hash' => Hash::make($request->password),
            'Role' => 'Patient',
        ]);

        Patient::create([
            'Patient_ID' => $user->User_ID,
            'First_Name' => $request->First_Name,
            'Last_Name' => $request->Last_Name,
            'DOB' => $request->DOB,
            'Phone' => $request->Phone,
            'Email' => $request->Email,
            'Emergency_Contact' => $request->Emergency_Contact,
        ]);

        return redirect()->route('patients.index')->with('success', 'Patient registered successfully.');
    }

    public function show(Patient $patient)
    {
        $patient->load([
            'appointments' => fn ($q) => $q->orderByDesc('Appt_Date'),
            'appointments.dentist.staff',
            'appointments.invoice',
            'medicalRecords.dentist.staff',
            'medicalRecords.treatmentPlans.procedures',
            'medicalRecords.prescriptions',
        ]);

        return view('patients.show', compact('patient'));
    }

    public function edit(Patient $patient)
    {
        return view('patients.edit', compact('patient'));
    }

    public function update(PatientRequest $request, Patient $patient)
    {
        $patient->update($request->only([
            'First_Name', 'Last_Name', 'DOB', 'Phone', 'Email', 'Emergency_Contact',
        ]));

        return redirect()->route('patients.index')->with('success', 'Patient details updated.');
    }

    /**
     * Deleting the patient cascades to the underlying USER record
     * (and from there, ON DELETE CASCADE removes the patient row).
     * Appointments use ON DELETE RESTRICT, so a patient with existing
     * appointments cannot be deleted — this mirrors the SQL schema.
     */
    public function destroy(Patient $patient)
    {
        if ($patient->appointments()->exists()) {
            return back()->with('error', 'Cannot delete a patient with existing appointment history. Cancel or archive their appointments first.');
        }

        $patient->user()->delete();

        return redirect()->route('patients.index')->with('success', 'Patient removed.');
    }
}
