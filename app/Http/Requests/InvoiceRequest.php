<?php

namespace App\Http\Requests;

use App\Models\Invoice;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class InvoiceRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'Appointment_ID' => ['required', 'exists:appointments,Appointment_ID'],
            'Total_Amt'      => ['required', 'numeric', 'gt:0'],
            'Status'         => ['required', Rule::in(Invoice::STATUSES)],
        ];
    }
}
