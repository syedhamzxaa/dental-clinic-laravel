<?php

namespace App\Http\Requests;

use App\Models\Reminder;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * BR7: a reminder must be scheduled before the appointment's date/time
 * (full check happens in the controller, since it needs the appointment's
 * Appt_Date + Start_Time combined).
 */
class ReminderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'Appointment_ID' => ['required', 'exists:appointments,Appointment_ID'],
            'Reminder_Type' => ['required', Rule::in(Reminder::TYPES)],
            'Schedule_Time' => ['required', 'date'],
        ];
    }
}
