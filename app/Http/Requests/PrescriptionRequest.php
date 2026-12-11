<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * BR11: Duration_Days must be a positive integer; Issue_Date must not be
 * a future date.
 */
class PrescriptionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'Record_ID' => ['required', 'exists:medical_records,Record_ID'],
            'Medication_Name' => ['required', 'string', 'max:100'],
            'Dosage_Instruction' => ['required', 'string'],
            'Duration_Days' => ['required', 'integer', 'min:1'],
            'Issue_Date' => ['required', 'date', 'before_or_equal:today'],
        ];
    }
}
