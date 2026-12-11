<?php

namespace App\Http\Controllers;

use App\Http\Requests\AdminStaffRequest;
use App\Models\AdministrativeStaff;
use App\Models\Staff;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminStaffController extends Controller
{
    public function index()
    {
        $staffMembers = AdministrativeStaff::with('staff')->get()
            ->sortBy(fn ($s) => $s->staff->Last_Name ?? '');

        return view('admin_staff.index', compact('staffMembers'));
    }

    public function create()
    {
        return view('admin_staff.create');
    }

    /**
     * BR1/BR2: creates the USER (Role=Staff), STAFF profile, and
     * ADMINISTRATIVE_STAFF specialization.
     */
    public function store(AdminStaffRequest $request)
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

        AdministrativeStaff::create([
            'Staff_ID' => $user->User_ID,
            'Shift_Type' => $request->Shift_Type,
            'Job_Title' => $request->Job_Title,
        ]);

        return redirect()->route('admin-staff.index')->with('success', 'Administrative staff member added.');
    }

    public function edit(AdministrativeStaff $adminStaff)
    {
        $adminStaff->load('staff');

        return view('admin_staff.edit', ['staff' => $adminStaff]);
    }

    public function update(AdminStaffRequest $request, AdministrativeStaff $adminStaff)
    {
        $adminStaff->staff->update($request->only([
            'First_Name', 'Last_Name', 'Email', 'Hire_Date', 'Salary',
        ]));

        $adminStaff->update($request->only(['Shift_Type', 'Job_Title']));

        return redirect()->route('admin-staff.index')->with('success', 'Staff profile updated.');
    }

    public function destroy(AdministrativeStaff $adminStaff)
    {
        $adminStaff->staff->user()->delete();

        return redirect()->route('admin-staff.index')->with('success', 'Staff member removed.');
    }
}
