<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * BR8: a medical record must reference exactly one appointment, dentist,
 * and patient. We only allow creating one for Completed appointments that
 * don't already have a record (checked in the controller).
 */
class MedicalRecordRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'Appointment_ID' => ['required', 'exists:appointments,Appointment_ID'],
            'Visit_Date' => ['required', 'date'],
            'Clinical_Notes' => ['nullable', 'string'],
            'X_File_References' => ['nullable', 'string'],
        ];
    }
}
