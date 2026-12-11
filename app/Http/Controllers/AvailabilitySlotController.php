<?php

namespace App\Http\Controllers;

use App\Http\Requests\AvailabilitySlotRequest;
use App\Models\AvailabilitySlot;
use App\Models\Dentist;
use Illuminate\Support\Facades\Auth;

class AvailabilitySlotController extends Controller
{
    /**
     * BR12: lists open (and optionally all) slots. Dentists viewing their
     * own schedule see all of their slots; admin staff and patients (when
     * booking) only see unbooked, future slots.
     */
    public function index()
    {
        $user = Auth::user();

        $query = AvailabilitySlot::with('dentist.staff')->orderBy('Work_Date')->orderBy('Start_Time');

        if ($user->isDentist()) {
            $query->where('Dentist_ID', $user->staff->dentist->Staff_ID);
        }

        $slots = $query->paginate(20);
        $dentists = Dentist::with('staff')->where('Status', 'Active')->get();

        return view('slots.index', compact('slots', 'dentists'));
    }

    public function create()
    {
        $user = Auth::user();
        $dentists = $user->isDentist()
            ? collect([$user->staff->dentist->load('staff')])
            : Dentist::with('staff')->where('Status', 'Active')->get();

        return view('slots.create', compact('dentists'));
    }

    public function store(AvailabilitySlotRequest $request)
    {
        AvailabilitySlot::create([
            'Dentist_ID' => $request->Dentist_ID,
            'Work_Date' => $request->Work_Date,
            'Start_Time' => $request->Start_Time,
            'End_Time' => $request->End_Time,
            'Is_Booked' => false,
        ]);

        return redirect()->route('slots.index')->with('success', 'Availability slot added.');
    }

    /**
     * BR5/BR12: a booked slot can never be removed without first cancelling
     * its appointment, since the appointment's FK constraint would block it.
     */
    public function destroy(AvailabilitySlot $slot)
    {
        if ($slot->Is_Booked) {
            return back()->with('error', 'This slot is already booked and linked to an appointment; it cannot be deleted.');
        }

        $slot->delete();

        return redirect()->route('slots.index')->with('success', 'Slot removed.');
    }
}
