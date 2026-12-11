<?php

namespace App\Http\Controllers;
use App\Models\Invoice;
use App\Models\AvailabilitySlot;
use App\Models\Appointment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class AppointmentController extends Controller
{
    public function __construct() { $this->middleware('auth'); }

    // ==========================================
    // 1. BOOKING / CREATE LOGIC
    // ==========================================
    public function create()
{
    $dentists = DB::table('dentists')
        ->join('staff', 'dentists.Staff_ID', '=', 'staff.Staff_ID')
        ->select('dentists.Staff_ID', 'dentists.Specialization', 'staff.First_Name', 'staff.Last_Name')
        ->get();

    return view('appointments.create', [
        'dentists'          => $dentists,
        'patients'          => DB::table('patients')->get(),
        'selectedDentistId' => null, // Add this
        'slots'             => []    // Add this
    ]);
}

public function getSlots($dentistId)
{
    // Ensure this matches your table structure exactly
    $slots = \App\Models\AvailabilitySlot::where('Dentist_ID', $dentistId)
                ->where('Is_Booked', 0)
                ->where('Work_Date', '>=', now()->toDateString())
                ->get();
    
    return response()->json($slots);
}

    public function store(Request $request)
    {
        $request->validate([
            'Slot_ID'    => 'required|exists:availability_slots,Slot_ID',
            'Dentist_ID' => 'required|exists:dentists,Staff_ID',
        ]);
        $slot = DB::table('availability_slots')->where('Slot_ID', $request->Slot_ID)->first();

        if (!$slot || $slot->Is_Booked) return back()->withErrors(['error' => 'Invalid slot.']);

        $user = Auth::user();

        // Only admin staff may book an appointment on behalf of another
        // patient; patients can only ever book for themselves.
        $patientId = ($user->isAdminStaff() && $request->filled('Patient_ID'))
            ? $request->Patient_ID
            : $user->User_ID;

        DB::transaction(function () use ($request, $slot, $patientId) {
            DB::table('appointments')->insert([
                'Patient_ID' => $patientId,
                'Dentist_ID' => $request->Dentist_ID ?? $slot->Dentist_ID,
                'Slot_ID'    => $request->Slot_ID,
                'Appt_Date'  => $slot->Work_Date,
                'Start_Time' => $slot->Start_Time,
                'End_Time'   => $slot->End_Time,
                'Status'     => 'Scheduled',
                'Notes'      => $request->Notes ?? '',
            ]);
            DB::table('availability_slots')->where('Slot_ID', $request->Slot_ID)->update(['Is_Booked' => 1]);
        });

        return redirect()->route('dashboard')->with('success', 'Booked successfully!');
    }

    // ==========================================
    // 2. MANAGEMENT LOGIC (Index, View, Cancel)
    // ==========================================
 public function index()
{
    $user = Auth::user();
    $query = Appointment::with(['patient', 'dentist.staff', 'slot']);

    // BR-scope: each role only sees the appointments relevant to them.
    // Patients only ever see their own bookings; dentists only see
    // appointments assigned to them; admin staff see everything so they
    // can manage the whole clinic's schedule.
    if ($user->isPatient()) {
        $query->where('Patient_ID', $user->User_ID);
    } elseif ($user->isDentist()) {
        $query->where('Dentist_ID', $user->User_ID);
    }
    // Administrative staff: no extra filter, they see all appointments.

    $appointments = $query->orderByDesc('Appt_Date')->orderByDesc('Start_Time')->paginate(10);

    return view('appointments.index', compact('appointments'));
}
    public function show($id)
    {
        $appointment = Appointment::with(['patient', 'dentist.staff', 'slot', 'invoice', 'medicalRecord'])
            ->findOrFail($id);

        $this->authorizeAccess($appointment);

        return view('appointments.show', compact('appointment'));
    }

    public function cancel($id)
    {
        $appointment = Appointment::findOrFail($id);
        $this->authorizeAccess($appointment);

        if (! $appointment->canTransitionTo('Cancelled')) {
            return back()->with('error', 'This appointment can no longer be cancelled.');
        }

        $appointment->update(['Status' => 'Cancelled']);
        DB::table('availability_slots')->where('Slot_ID', $appointment->Slot_ID)->update(['Is_Booked' => 0]);
        return redirect()->route('appointments.index')->with('success', 'Cancelled.');
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate(['Status' => 'required|in:Scheduled,Confirmed,Completed,Cancelled']);

        $appointment = Appointment::findOrFail($id);

        // Only the dentist assigned to this appointment (or admin staff)
        // may change its status.
        $user = Auth::user();
        if ($user->isDentist() && (int) $appointment->Dentist_ID !== (int) $user->User_ID) {
            abort(403, 'You may only update appointments assigned to you.');
        }

        if (! $appointment->canTransitionTo($request->Status)) {
            return back()->with('error', "Cannot move this appointment from {$appointment->Status} to {$request->Status}.");
        }

        $appointment->update(['Status' => $request->Status]);

        if ($request->Status === 'Cancelled') {
            DB::table('availability_slots')->where('Slot_ID', $appointment->Slot_ID)->update(['Is_Booked' => 0]);
        }

        return back()->with('success', 'Status updated.');
    }

    /**
     * A patient may only view/cancel their own appointment; a dentist only
     * one assigned to them. Admin staff can access any appointment.
     */
    private function authorizeAccess(Appointment $appointment): void
    {
        $user = Auth::user();

        if ($user->isPatient() && (int) $appointment->Patient_ID !== (int) $user->User_ID) {
            abort(403, 'You may only view your own appointments.');
        }

        if ($user->isDentist() && (int) $appointment->Dentist_ID !== (int) $user->User_ID) {
            abort(403, 'You may only view appointments assigned to you.');
        }
    }
}