<?php

namespace App\Http\Controllers;
use App\Models\Appointment;
use App\Models\Patient;
use App\Models\Invoice;
use App\Models\Reminder;
use App\Models\Dentist;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
{
    $user = Auth::user();

    // NOTE: users.Role only ever stores 'Patient' or 'Staff' (per the ERD's
    // disjoint/total specialization). Whether a Staff member is a Dentist or
    // Administrative Staff is determined via the STAFF -> DENTIST /
    // STAFF -> ADMINISTRATIVE_STAFF relationship, never via a literal string
    // on the Role column. Route to the correct dashboard using those
    // relationships instead of comparing Role to 'dentist'/'admin' directly.
    if ($user->isPatient()) {
        return $this->patientDashboard($user);
    }

    if ($user->isDentist()) {
        return $this->dentistDashboard($user);
    }

    if ($user->isAdminStaff()) {
        return $this->adminDashboard($user);
    }

    // A Staff account that is neither a Dentist nor Administrative Staff
    // record is an incomplete registration; send them somewhere safe
    // instead of crashing.
    abort(403, 'Your staff account is not fully set up. Please contact an administrator.');
}

    private function patientDashboard($user)
    {
        // 1. Fetch Patient details using Eloquent
        $patient = Patient::where('Patient_ID', $user->User_ID)->first();

        // 2. Fetch Upcoming Appointments (own bookings only) using Eloquent
        $upcomingAppointments = Appointment::with(['dentist.staff', 'slot'])
            ->where('Patient_ID', $user->User_ID)
            ->whereIn('Status', ['Scheduled', 'Confirmed'])
            ->where('Appt_Date', '>=', now()->toDateString())
            ->orderBy('Appt_Date')
            ->get();

        // 3. Fetch Recent Invoices (own invoices only) using Eloquent
        $recentInvoices = Invoice::whereHas('appointment', fn ($q) =>
            $q->where('Patient_ID', $user->User_ID))
            ->orderBy('Invoice_ID', 'desc')
            ->take(5)
            ->get();

        // 4. Fetch History (own past appointments only) using Eloquent
        $history = Appointment::with(['dentist.staff', 'slot'])
            ->where('Patient_ID', $user->User_ID)
            ->where('Appt_Date', '<', now()->toDateString())
            ->orderByDesc('Appt_Date')
            ->get();

        // 5. Return the view with all variables defined
        return view('dashboard.patient', [
            'patient'        => $patient,
            'upcoming'       => $upcomingAppointments,
            'recentInvoices' => $recentInvoices,
            'unpaid_count'   => $recentInvoices->where('Status', 'Unpaid')->count(),
            'unpaidInvoices' => $recentInvoices->where('Status', 'Unpaid'),
            'history'        => $history,
        ]);
    }

    private function dentistDashboard($user)
    {
        // Use the Eloquent relationships (User -> Staff -> Dentist) so the
        // view can safely call $dentist->staff->Last_Name etc.
        $dentist = \App\Models\Dentist::with('staff')->findOrFail($user->User_ID);

        $todayAppointments = Appointment::with('patient')
            ->where('Dentist_ID', $user->User_ID)
            ->whereDate('Appt_Date', now()->toDateString())
            ->orderBy('Start_Time')
            ->get();

        $upcoming = Appointment::with('patient')
            ->where('Dentist_ID', $user->User_ID)
            ->whereIn('Status', ['Scheduled', 'Confirmed'])
            ->where('Appt_Date', '>=', now()->toDateString())
            ->orderBy('Appt_Date')
            ->orderBy('Start_Time')
            ->take(10)
            ->get();

        $openSlots = \App\Models\AvailabilitySlot::where('Dentist_ID', $user->User_ID)
            ->where('Is_Booked', 0)
            ->where('Work_Date', '>=', now()->toDateString())
            ->orderBy('Work_Date')
            ->orderBy('Start_Time')
            ->get();

        $stats = [
            'total_appointments' => Appointment::where('Dentist_ID', $user->User_ID)->count(),
            'completed'          => Appointment::where('Dentist_ID', $user->User_ID)->where('Status', 'Completed')->count(),
            'cancelled'          => Appointment::where('Dentist_ID', $user->User_ID)->where('Status', 'Cancelled')->count(),
            'open_slots'         => $openSlots->count(),
        ];

        return view('dashboard.dentist', [
            'dentist'           => $dentist,
            'todayAppointments' => $todayAppointments,
            'upcoming'          => $upcoming,
            'openSlots'         => $openSlots,
            'stats'             => $stats,
        ]);
    }

    // Inside DashboardController.php, adminDashboard method:
// In your adminDashboard method:
protected function adminDashboard($user)
{
    // Eager load relationships so $appointment->patient works in your View
    $todayAppointments = Appointment::with(['patient', 'dentist.staff'])
        ->whereDate('Appt_Date', today())
        ->get();

    // Use Models for stats
    $stats = [
        'total_patients' => Patient::count(),
        'total_appointments_today' => $todayAppointments->count(),
        'scheduled' => Appointment::where('Status', 'Scheduled')->count(),
        'confirmed' => Appointment::where('Status', 'Confirmed')->count(),
        'unpaid_invoices' => Invoice::where('Status', '!=', 'Paid')->count(),
        'pending_reminders' => Reminder::where('Delivery_Status', 'Pending')->count(),
    ];

    $recentInvoices = Invoice::with('appointment.patient')->latest()->take(5)->get();

    return view('dashboard.admin', compact('todayAppointments', 'stats', 'recentInvoices'));
}
}