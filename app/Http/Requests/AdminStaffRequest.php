<?php

namespace App\Http\Requests;

use App\Models\AdministrativeStaff;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AdminStaffRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $isCreate = $this->isMethod('post');

        $rules = [
            'First_Name' => ['required', 'string', 'max:50'],
            'Last_Name' => ['required', 'string', 'max:50'],
            'Email' => ['nullable', 'email', 'max:100'],
            'Hire_Date' => ['required', 'date'],
            'Salary' => ['required', 'numeric', 'gt:0'],
            'Shift_Type' => ['required', Rule::in(AdministrativeStaff::SHIFT_TYPES)],
            'Job_Title' => ['required', 'string', 'max:100'],
        ];

        if ($isCreate) {
            $rules['Username'] = ['required', 'string', 'max:50', 'unique:users,Username'];
            $rules['password'] = ['required', 'string', 'min:6'];
        }

        return $rules;
    }
}
