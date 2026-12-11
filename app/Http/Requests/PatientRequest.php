<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PatientRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $patientId = $this->route('patient')?->Patient_ID;

        $rules = [
            'First_Name' => ['required', 'string', 'max:50'],
            'Last_Name' => ['required', 'string', 'max:50'],
            'DOB' => ['required', 'date', 'before:today'],
            'Phone' => ['required', 'string', 'max:20'],
            'Email' => ['nullable', 'email', 'max:100'],
            'Emergency_Contact' => ['required', 'string', 'max:150'],
        ];

        if ($this->isMethod('post') && ! $patientId) {
            // Creating a brand-new patient (and underlying user) via the admin panel.
            $rules['Username'] = ['required', 'string', 'max:50', 'unique:users,Username'];
            $rules['password'] = ['required', 'string', 'min:6'];
        }

        return $rules;
    }
}
