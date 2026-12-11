<?php

namespace App\Http\Controllers;

use App\Models\TreatmentPlan;
use App\Models\TreatmentProcedure;
use Illuminate\Http\Request;

class TreatmentProcedureController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        if ($user->isPatient()) {
            $procedures = TreatmentProcedure::whereHas('treatmentPlan.medicalRecord', function ($query) use ($user) {
                $query->where('Patient_ID', $user->User_ID);
            })->with(['treatmentPlan.medicalRecord.dentist.staff'])->latest()->get();
        } elseif ($user->isDentist()) {
            $procedures = TreatmentProcedure::whereHas('treatmentPlan.medicalRecord', function ($query) use ($user) {
                $query->where('Dentist_ID', $user->User_ID);
            })->with(['treatmentPlan.medicalRecord.patient'])->latest()->get();
        } else {
            // Admin Staff
            $procedures = TreatmentProcedure::with(['treatmentPlan.medicalRecord.patient', 'treatmentPlan.medicalRecord.dentist.staff'])->latest()->get();
        }

        return view('treatment_procedures.index', compact('procedures'));
    }

    public function create(TreatmentPlan $treatmentPlan)
    {
        return view('treatment_procedures.create', compact('treatmentPlan'));
    }

    /**
     * BR10: a plan must have at least one procedure.
     * Composite uniqueness: (Plan_ID, Procedure_Code) validated here.
     * Tooth_Number in range 1-32.
     */
    public function store(Request $request, TreatmentPlan $treatmentPlan)
    {
        $request->validate([
            'Procedure_Code' => [
                'required', 'string', 'max:20',
                function ($attr, $val, $fail) use ($treatmentPlan) {
                    $exists = TreatmentProcedure::where('Plan_ID', $treatmentPlan->Plan_ID)
                        ->where('Procedure_Code', $val)->exists();
                    if ($exists) {
                        $fail("Procedure code '{$val}' already exists in this treatment plan.");
                    }
                },
            ],
            'Procedure_Name' => ['required', 'string', 'max:100'],
            'Cost'           => ['required', 'numeric', 'gte:0'],
            'Tooth_Number'   => ['nullable', 'integer', 'between:1,32'],
        ]);

        TreatmentProcedure::create([
            'Plan_ID'        => $treatmentPlan->Plan_ID,
            'Procedure_Code' => $request->Procedure_Code,
            'Procedure_Name' => $request->Procedure_Name,
            'Cost'           => $request->Cost,
            'Tooth_Number'   => $request->Tooth_Number,
        ]);

        return redirect()->route('medical-records.show', $treatmentPlan->Record_ID)
            ->with('success', 'Procedure added to treatment plan.');
    }

    public function destroy(TreatmentProcedure $treatmentProcedure)
    {
        $plan = $treatmentProcedure->treatmentPlan;

        // BR10: a plan must retain at least one procedure.
        if ($plan->procedures()->count() <= 1) {
            return back()->with('error', 'BR10: A treatment plan must have at least one procedure. Delete the plan itself if no procedures are needed.');
        }

        $recordId = $plan->Record_ID;
        $treatmentProcedure->delete();

        return redirect()->route('medical-records.show', $recordId)
            ->with('success', 'Procedure removed.');
    }
}
