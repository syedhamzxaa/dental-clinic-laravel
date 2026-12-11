<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * BR10: TREATMENT_PROCEDURE is a weak entity keyed by {Plan_ID, Procedure_Code}.
 * Tooth_Number must fall between 1 and 32 inclusive when supplied.
 */
class TreatmentProcedureRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $procedureId = $this->route('treatment_procedure')?->Procedure_ID;

        return [
            'Plan_ID' => ['required', 'exists:treatment_plans,Plan_ID'],
            'Procedure_Code' => [
                'required', 'string', 'max:20',
                Rule::unique('treatment_procedures', 'Procedure_Code')
                    ->where('Plan_ID', $this->Plan_ID)
                    ->ignore($procedureId, 'Procedure_ID'),
            ],
            'Procedure_Name' => ['required', 'string', 'max:100'],
            'Cost' => ['required', 'numeric', 'min:0'],
            'Tooth_Number' => ['nullable', 'integer', 'between:1,32'],
        ];
    }
}
