<?php

namespace App\Http\Requests;

use App\Models\Appointment;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * BR15: Status lifecycle Scheduled -> Confirmed -> Completed | Cancelled.
 * The actual legality of the transition (based on current state) is
 * re-checked in the controller via Appointment::canTransitionTo().
 */
class UpdateAppointmentStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'Status' => ['required', Rule::in(Appointment::STATUSES)],
        ];
    }
}
