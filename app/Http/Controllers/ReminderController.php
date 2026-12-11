<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Reminder;
use Illuminate\Http\Request;

class ReminderController extends Controller
{
    public function index()
    {
        $reminders = Reminder::with(['appointment.patient'])
            ->orderBy('Schedule_Time')
            ->paginate(20);

        return view('reminders.index', compact('reminders'));
    }

    public function create(Request $request)
    {
        $appointments = Appointment::whereIn('Status', ['Scheduled', 'Confirmed'])
            ->with('patient')
            ->orderBy('Appt_Date')
            ->get();

        $selectedAppt = $request->appointment_id
            ? Appointment::find($request->appointment_id) : null;

        return view('reminders.create', compact('appointments', 'selectedAppt'));
    }

    /**
     * BR7: Schedule_Time must be strictly before the appointment's date+time.
     * Delivery_Status defaults to Pending.
     */
    public function store(Request $request)
    {
        $request->validate([
            'Appointment_ID' => ['required', 'exists:appointments,Appointment_ID'],
            'Reminder_Type'  => ['required', 'in:SMS,Email'],
            'Schedule_Time'  => ['required', 'date'],
        ]);

        $appt = Appointment::findOrFail($request->Appointment_ID);
        $apptDateTime = $appt->Appt_Date->toDateString() . ' ' . $appt->Start_Time;

        if ($request->Schedule_Time >= $apptDateTime) {
            return back()->withInput()
                ->with('error', 'BR7 Violation: Reminder must be scheduled before the appointment date/time (' . $apptDateTime . ').');
        }

        Reminder::create([
            'Appointment_ID' => $request->Appointment_ID,
            'Reminder_Type'  => $request->Reminder_Type,
            'Schedule_Time'  => $request->Schedule_Time,
            'Delivery_Status' => 'Pending',
        ]);

        return redirect()->route('reminders.index')->with('success', 'Reminder scheduled.');
    }

    /**
     * Mark a reminder as Sent or Failed (admin operation).
     */
    public function update(Request $request, Reminder $reminder)
    {
        $request->validate(['Delivery_Status' => ['required', 'in:Pending,Sent,Failed']]);

        $data = ['Delivery_Status' => $request->Delivery_Status];
        if ($request->Delivery_Status === 'Sent') {
            $data['Sent_Time'] = now();
        }

        $reminder->update($data);

        return back()->with('success', 'Reminder status updated.');
    }

    public function destroy(Reminder $reminder)
    {
        $reminder->delete();
        return redirect()->route('reminders.index')->with('success', 'Reminder deleted.');
    }
}
