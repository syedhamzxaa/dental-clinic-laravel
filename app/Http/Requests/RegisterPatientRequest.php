<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Validates new patient self-registration.
 * BR14: Emergency_Contact is mandatory.
 */
class RegisterPatientRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'Username' => ['required', 'string', 'max:50', 'unique:users,Username'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
            'First_Name' => ['required', 'string', 'max:50'],
            'Last_Name' => ['required', 'string', 'max:50'],
            'DOB' => ['required', 'date', 'before:today'],
            'Phone' => ['required', 'string', 'max:20'],
            'Email' => ['nullable', 'email', 'max:100'],
            'Emergency_Contact' => ['required', 'string', 'max:150'],
        ];
    }
}
