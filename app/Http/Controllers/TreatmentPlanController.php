<?php

namespace App\Http\Controllers;

use App\Models\MedicalRecord;
use App\Models\TreatmentPlan;
use Illuminate\Http\Request;

class TreatmentPlanController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        if ($user->isPatient()) {
            $plans = TreatmentPlan::whereHas('medicalRecord', function ($query) use ($user) {
                $query->where('Patient_ID', $user->User_ID);
            })->with(['medicalRecord.dentist.staff', 'procedures'])->latest()->get();
        } elseif ($user->isDentist()) {
            $plans = TreatmentPlan::whereHas('medicalRecord', function ($query) use ($user) {
                $query->where('Dentist_ID', $user->User_ID);
            })->with(['medicalRecord.patient', 'procedures'])->latest()->get();
        } else {
            // Admin Staff
            $plans = TreatmentPlan::with(['medicalRecord.patient', 'medicalRecord.dentist.staff', 'procedures'])->latest()->get();
        }

        return view('treatment_plans.index', compact('plans'));
    }

    public function create(MedicalRecord $medicalRecord)
    {
        return view('treatment_plans.create', compact('medicalRecord'));
    }

    /**
     * BR9: belongs to exactly one medical record.
     */
    public function store(Request $request, MedicalRecord $medicalRecord)
    {
        $request->validate([
            'Diagnosis'     => ['required', 'string'],
            'Status'        => ['required', 'in:Pending,In Progress,Completed,Cancelled'],
            'Creation_Date' => ['required', 'date'],
        ]);

        $plan = TreatmentPlan::create([
            'Record_ID'     => $medicalRecord->Record_ID,
            'Diagnosis'     => $request->Diagnosis,
            'Status'        => $request->Status,
            'Creation_Date' => $request->Creation_Date,
        ]);

        return redirect()->route('medical-records.show', $medicalRecord)
            ->with('success', 'Treatment plan added.');
    }

    public function edit(TreatmentPlan $treatmentPlan)
    {
        $treatmentPlan->load('medicalRecord');
        return view('treatment_plans.edit', compact('treatmentPlan'));
    }

    public function update(Request $request, TreatmentPlan $treatmentPlan)
    {
        $request->validate([
            'Diagnosis' => ['required', 'string'],
            'Status'    => ['required', 'in:Pending,In Progress,Completed,Cancelled'],
        ]);

        $treatmentPlan->update($request->only(['Diagnosis', 'Status']));

        return redirect()->route('medical-records.show', $treatmentPlan->Record_ID)
            ->with('success', 'Treatment plan updated.');
    }

    public function destroy(TreatmentPlan $treatmentPlan)
    {
        $recordId = $treatmentPlan->Record_ID;
        $treatmentPlan->delete();
        return redirect()->route('medical-records.show', $recordId)
            ->with('success', 'Treatment plan removed.');
    }
}
