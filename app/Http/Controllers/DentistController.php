<?php

namespace App\Http\Controllers;

use App\Http\Requests\DentistRequest;
use App\Models\Dentist;
use App\Models\Staff;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DentistController extends Controller
{
    public function index()
    {
        $dentists = Dentist::with('staff')
            ->withCount('appointments')
            ->get()
            ->sortBy(fn ($d) => $d->staff->Last_Name ?? '');

        return view('dentists.index', compact('dentists'));
    }

    public function create()
    {
        return view('dentists.create');
    }

    /**
     * BR1/BR2: creates the USER (Role=Staff), the STAFF profile, and the
     * DENTIST specialization in one transaction-like sequence.
     * BR13: License_Number unique + Specialization required.
     */
    public function store(DentistRequest $request)
    {
        $user = User::create([
            'Username' => $request->Username,
            'Password_Hash' => Hash::make($request->password),
            'Role' => 'Staff',
        ]);

        Staff::create([
            'Staff_ID' => $user->User_ID,
            'First_Name' => $request->First_Name,
            'Last_Name' => $request->Last_Name,
            'Email' => $request->Email,
            'Hire_Date' => $request->Hire_Date,
            'Salary' => $request->Salary,
        ]);

        Dentist::create([
            'Staff_ID' => $user->User_ID,
            'License_Number' => $request->License_Number,
            'Specialization' => $request->Specialization,
            'Experience_Years' => $request->Experience_Years,
            'Status' => $request->Status,
            'Notes' => $request->Notes,
        ]);

        return redirect()->route('dentists.index')->with('success', 'Dentist added successfully.');
    }

    public function show(Dentist $dentist)
    {
        $dentist->load([
            'staff',
            'appointments' => fn ($q) => $q->orderByDesc('Appt_Date'),
            'appointments.patient',
            'availabilitySlots' => fn ($q) => $q->orderBy('Work_Date')->orderBy('Start_Time'),
        ]);

        return view('dentists.show', compact('dentist'));
    }

    public function edit(Dentist $dentist)
    {
        $dentist->load('staff');

        return view('dentists.edit', compact('dentist'));
    }

    public function update(DentistRequest $request, Dentist $dentist)
    {
        $dentist->staff->update($request->only([
            'First_Name', 'Last_Name', 'Email', 'Hire_Date', 'Salary',
        ]));

        $dentist->update($request->only([
            'License_Number', 'Specialization', 'Experience_Years', 'Status', 'Notes',
        ]));

        return redirect()->route('dentists.index')->with('success', 'Dentist profile updated.');
    }

    public function destroy(Dentist $dentist)
    {
        if ($dentist->appointments()->exists()) {
            return back()->with('error', 'Cannot remove a dentist with existing appointment history.');
        }

        $dentist->staff->user()->delete();

        return redirect()->route('dentists.index')->with('success', 'Dentist removed.');
    }
}
