<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\MedicalRecord;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MedicalRecordController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $query = MedicalRecord::with(['patient', 'dentist.staff', 'appointment'])->latest('Visit_Date');

        if ($user->isPatient()) {
            $query->where('Patient_ID', $user->patient->Patient_ID);
        } elseif ($user->isDentist()) {
            $query->where('Dentist_ID', $user->staff->dentist->Staff_ID);
        }

        $records = $query->paginate(20);
        return view('medical-records.index', compact('records'));
    }

    public function create(Request $request)
    {
        // Only completed appointments without a record can have a record created.
        
        $appointments = Appointment::where('Status', 'Completed')
            ->whereDoesntHave('medicalRecord')
            ->with(['patient', 'dentist.staff'])
            ->get();

        $selectedAppt = $request->appointment_id
            ? Appointment::with('patient','dentist.staff')->find($request->appointment_id)
            : null;

        return view('medical-records.create', compact('appointments', 'selectedAppt'));
    }

    /**
     * BR8: links exactly one appointment, dentist, patient.
     * The appointment must be Completed.
     */
   public function store(Request $request)
{
    $request->validate([
        'Appointment_ID'    => 'required|exists:appointments,Appointment_ID',
        'Visit_Date'        => 'required|date',
        'Clinical_Notes'    => 'nullable|string',
        'X_File_References' => 'nullable|string|max:500',
    ]);

    // 1. Check if a record already exists to prevent the 1062 error
    $existingRecord = MedicalRecord::where('Appointment_ID', $request->Appointment_ID)->first();
    
    if ($existingRecord) {
        return back()->with('error', 'A medical record already exists for this appointment.');
    }

    $appt = Appointment::findOrFail($request->Appointment_ID);
    $user = Auth::user();

    if (!$user->dentistProfile) {
        return back()->with('error', 'You do not have a registered Dentist profile linked to your account.');
    }

    // 2. Assign the created record to a variable ($record)
    $record = MedicalRecord::create([
        'Appointment_ID'    => $appt->Appointment_ID,
        'Dentist_ID'        => $user->dentistProfile->Staff_ID, 
        'Patient_ID'        => $appt->Patient_ID,
        'Visit_Date'        => $request->Visit_Date,
        'Clinical_Notes'    => $request->Clinical_Notes,
        'X_File_References' => $request->X_File_References,
    ]);

    // 3. Now $record is defined and can be used in the route
    return redirect()->route('medical-records.show', $record->id)->with('success', 'Medical record created successfully!');
} public function show(MedicalRecord $medicalRecord)
    {
        $user = Auth::user();
        if ($user->isPatient() && $medicalRecord->Patient_ID !== $user->patient->Patient_ID) {
            abort(403);
        }

        $medicalRecord->load([
            'patient', 'dentist.staff', 'appointment',
            'treatmentPlans.procedures',
            'prescriptions',
        ]);

        return view('medical-records.show', compact('medicalRecord'));
    }

    public function edit(MedicalRecord $medicalRecord)
    {
        return view('medical-records.edit', compact('medicalRecord'));
    }

    public function update(Request $request, MedicalRecord $medicalRecord)
    {
        $request->validate([
            'Visit_Date'        => ['required', 'date'],
            'Clinical_Notes'    => ['nullable', 'string'],
            'X_File_References' => ['nullable', 'string', 'max:500'],
        ]);

        $medicalRecord->update($request->only(['Visit_Date', 'Clinical_Notes', 'X_File_References']));
        return redirect()->route('medical-records.show', $medicalRecord)
            ->with('success', 'Medical record updated.');
    }
}
