<?php

namespace App\Http\Requests;

use App\Models\Dentist;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class DentistRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $dentistId = $this->route('dentist')?->Staff_ID;
        $isCreate = $this->isMethod('post');

        $rules = [
            'First_Name' => ['required', 'string', 'max:50'],
            'Last_Name' => ['required', 'string', 'max:50'],
            'Email' => ['nullable', 'email', 'max:100'],
            'Hire_Date' => ['required', 'date'],
            'Salary' => ['required', 'numeric', 'gt:0'],
            'License_Number' => [
                'required', 'string', 'max:50',
                Rule::unique('dentists', 'License_Number')->ignore($dentistId, 'Staff_ID'),
            ],
            'Specialization' => ['required', Rule::in(Dentist::SPECIALIZATIONS)],
            'Experience_Years' => ['required', 'integer', 'min:0'],
            'Status' => ['required', Rule::in(Dentist::STATUSES)],
            'Notes' => ['nullable', 'string'],
        ];

        if ($isCreate) {
            $rules['Username'] = ['required', 'string', 'max:50', 'unique:users,Username'];
            $rules['password'] = ['required', 'string', 'min:6'];
        }

        return $rules;
    }
}
