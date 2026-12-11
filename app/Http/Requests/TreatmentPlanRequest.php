<?php

namespace App\Http\Requests;

use App\Models\TreatmentPlan;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * BR9: every treatment plan must belong to exactly one medical record.
 */
class TreatmentPlanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'Record_ID' => ['required', 'exists:medical_records,Record_ID'],
            'Diagnosis' => ['required', 'string'],
            'Status' => ['required', Rule::in(TreatmentPlan::STATUSES)],
            'Creation_Date' => ['required', 'date'],
        ];
    }
}
