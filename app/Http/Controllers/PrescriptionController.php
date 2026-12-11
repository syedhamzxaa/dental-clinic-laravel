<?php

namespace App\Http\Controllers;

use App\Models\MedicalRecord;
use App\Models\Prescription;
use Illuminate\Http\Request;

class PrescriptionController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        if ($user->isPatient()) {
            $prescriptions = Prescription::whereHas('medicalRecord', function ($query) use ($user) {
                $query->where('Patient_ID', $user->User_ID);
            })->with(['medicalRecord.dentist.staff'])->latest()->get();
        } elseif ($user->isDentist()) {
            $prescriptions = Prescription::whereHas('medicalRecord', function ($query) use ($user) {
                $query->where('Dentist_ID', $user->User_ID);
            })->with(['medicalRecord.patient'])->latest()->get();
        } else {
            // Admin Staff
            $prescriptions = Prescription::with(['medicalRecord.patient', 'medicalRecord.dentist.staff'])->latest()->get();
        }

        return view('prescriptions.index', compact('prescriptions'));
    }

    public function create(MedicalRecord $medicalRecord)
    {
        return view('prescriptions.create', compact('medicalRecord'));
    }

    /**
     * BR11: Duration_Days > 0; Issue_Date must not be future.
     */
    public function store(Request $request, MedicalRecord $medicalRecord)
    {
        $request->validate([
            'Medication_Name'    => ['required', 'string', 'max:100'],
            'Dosage_Instruction' => ['required', 'string'],
            'Duration_Days'      => ['required', 'integer', 'min:1'],
            'Issue_Date'         => ['required', 'date', 'before_or_equal:today'],
        ], [
            'Issue_Date.before_or_equal' => 'BR11: Issue date cannot be a future date.',
            'Duration_Days.min'          => 'BR11: Duration must be at least 1 day.',
        ]);

        Prescription::create([
            'Record_ID'          => $medicalRecord->Record_ID,
            'Medication_Name'    => $request->Medication_Name,
            'Dosage_Instruction' => $request->Dosage_Instruction,
            'Duration_Days'      => $request->Duration_Days,
            'Issue_Date'         => $request->Issue_Date,
        ]);

        return redirect()->route('medical-records.show', $medicalRecord)
            ->with('success', 'Prescription added.');
    }

    public function edit(Prescription $prescription)
    {
        $prescription->load('medicalRecord');
        return view('prescriptions.edit', compact('prescription'));
    }

    public function update(Request $request, Prescription $prescription)
    {
        $request->validate([
            'Medication_Name'    => ['required', 'string', 'max:100'],
            'Dosage_Instruction' => ['required', 'string'],
            'Duration_Days'      => ['required', 'integer', 'min:1'],
            'Issue_Date'         => ['required', 'date', 'before_or_equal:today'],
        ], [
            'Issue_Date.before_or_equal' => 'BR11: Issue date cannot be a future date.',
        ]);

        $prescription->update($request->only([
            'Medication_Name', 'Dosage_Instruction', 'Duration_Days', 'Issue_Date',
        ]));

        return redirect()->route('medical-records.show', $prescription->Record_ID)
            ->with('success', 'Prescription updated.');
    }

    public function destroy(Prescription $prescription)
    {
        $recordId = $prescription->Record_ID;
        $prescription->delete();
        return redirect()->route('medical-records.show', $recordId)
            ->with('success', 'Prescription removed.');
    }
}
