<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * BR3/BR4/BR5: every appointment requires exactly one patient, one
 * dentist, and one (unbooked) availability slot.
 */
class AppointmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [
            'Dentist_ID' => ['required', 'exists:dentists,Staff_ID'],
            'Slot_ID' => ['required', 'exists:availability_slots,Slot_ID'],
            'Notes' => ['nullable', 'string'],
        ];

        // Admin/dentist booking on behalf of a patient must specify which patient.
        if ($this->user()->isStaff()) {
            $rules['Patient_ID'] = ['required', 'exists:patients,Patient_ID'];
        }

        return $rules;
    }
}
