<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * BR12: End_Time must be after Start_Time.
 */
class AvailabilitySlotRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'Dentist_ID' => ['required', 'exists:dentists,Staff_ID'],
            'Work_Date' => ['required', 'date', 'after_or_equal:today'],
            'Start_Time' => ['required'],
            'End_Time' => ['required', 'after:Start_Time'],
        ];
    }

    public function messages(): array
    {
        return [
            'End_Time.after' => 'End time must be later than the start time.',
        ];
    }
}
