<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\Staff;
use App\Models\Dentist;
use App\Models\AdministrativeStaff;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Exception;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) return redirect()->route('dashboard');
        return view('auth.login');
    }

    // FIX 1: login() was just calling showLogin() again — it never processed credentials
    public function login(Request $request)
    {
        $request->validate([
            'Username' => 'required|string',
            'password' => 'required|string',
        ]);

        $user = User::where('Username', $request->Username)->first();

        if ($user && Hash::check($request->password, $user->Password_Hash)) {
            Auth::login($user, $request->boolean('remember'));
            $request->session()->regenerate();
            return redirect()->intended(route('dashboard'));
        }

        return back()
            ->withInput(['Username' => $request->Username])
            ->withErrors(['Username' => 'These credentials do not match our records.']);
    }

    public function showRegister()
    {
        if (Auth::check()) return redirect()->route('dashboard');
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'Username'       => 'required|unique:users,Username',
            'password'       => 'required|confirmed',
            'role'           => 'required|in:Patient,Staff',
            'staff_type'     => 'required_if:role,Staff|nullable|in:Dentist,Admin',
            'First_Name'     => 'required|string',
            'Last_Name'      => 'required|string',
            'DOB'            => 'required_if:role,Patient|nullable|date',
            'Phone'          => 'required_if:role,Patient|nullable|string|max:20',
            'Emergency_Contact' => 'required_if:role,Patient|nullable|string|max:150',
            'License_Number' => 'required_if:staff_type,Dentist',
            'Specialization' => 'required_if:staff_type,Dentist',
            // FIX: Shift_Type must match the ENUM values in the database
            'Shift_Type'     => 'required_if:staff_type,Admin|nullable|in:Morning,Evening,Night',
            'Job_Title'      => 'nullable|string|max:100',
        ], [
            'DOB.required_if' => 'Date of birth is required for patient registration.',
            'Phone.required_if' => 'A phone number is required for patient registration.',
            'Emergency_Contact.required_if' => 'An emergency contact is required for patient registration.',
        ]);

        try {
            DB::transaction(function () use ($request) {
                $user = User::create([
                    'Username'      => $request->Username,
                    'Password_Hash' => Hash::make($request->password),
                    'Role'          => $request->role,
                ]);

                if ($request->role === 'Patient') {
                    Patient::create([
                        'Patient_ID'        => $user->User_ID,
                        'First_Name'        => $request->First_Name,
                        'Last_Name'         => $request->Last_Name,
                        'DOB'               => $request->DOB,
                        'Phone'             => $request->Phone,
                        'Email'             => $request->Email,
                        'Emergency_Contact' => $request->Emergency_Contact,
                    ]);
                } else {
                    $staff = Staff::create([
                        'Staff_ID'   => $user->User_ID,
                        'First_Name' => $request->First_Name,
                        'Last_Name'  => $request->Last_Name,
                        'Email'      => $request->Email,
                        'Hire_Date'  => now(),
                        'Salary'     => 0.00,
                    ]);

                    if ($request->staff_type === 'Dentist') {
                        Dentist::create([
                            'Staff_ID'         => $staff->Staff_ID,
                            'License_Number'   => $request->License_Number,
                            'Specialization'   => $request->Specialization,
                            'Experience_Years' => $request->Experience_Years ?? 0,
                            'Status'           => 'Active',
                        ]);
                    } elseif ($request->staff_type === 'Admin') {
                        AdministrativeStaff::create([
                            'Staff_ID'   => $staff->Staff_ID,
                            'Shift_Type' => $request->Shift_Type ?? 'Morning',
                            'Job_Title'  => $request->Job_Title  ?? 'Receptionist',
                        ]);
                    }
                }

                Auth::login($user);
            });

            return redirect()->route('dashboard')->with('success', 'Registration successful!');

        } catch (Exception $e) {
            return back()->withErrors(['error' => 'Registration failed: ' . $e->getMessage()])->withInput();
        }
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login')->with('success', 'Logged out successfully.');
    }
}
