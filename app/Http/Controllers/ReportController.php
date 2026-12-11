<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Dentist;
use App\Models\Invoice;
use App\Models\Patient;
use App\Models\Reminder;
use App\Models\TreatmentProcedure;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index()
    {
        // Q2: Upcoming scheduled/confirmed appointments
        $upcoming = Appointment::with(['patient','dentist.staff','slot'])
            ->whereIn('Status', ['Scheduled','Confirmed'])
            ->orderBy('Appt_Date')->orderBy('Start_Time')
            ->get();

        // Q3: Revenue per dentist (completed appointments only)
        $revenueByDentist = Dentist::with('staff')
            ->withCount(['appointments as completed_count' => fn($q) =>
                $q->where('Status','Completed')])
            ->get()
            ->map(function ($dentist) {
                $dentist->total_revenue = TreatmentProcedure::whereHas('treatmentPlan.medicalRecord.appointment',
                    fn($q) => $q->where('Dentist_ID', $dentist->Staff_ID)->where('Status','Completed')
                )->sum('Cost');
                return $dentist;
            })
            ->sortByDesc('total_revenue');

        // Q4: Unpaid / partial invoices
        $unpaidInvoices = Invoice::with(['appointment.patient'])
            ->whereIn('Status', ['Unpaid','Partial'])
            ->orderByDesc('Total_Amt')
            ->get();

        // Q8: Treatment procedure statistics
        $procedureStats = TreatmentProcedure::select(
            'Procedure_Name',
            DB::raw('COUNT(*) as times_performed'),
            DB::raw('AVG(Cost) as avg_cost'),
            DB::raw('MIN(Cost) as min_cost'),
            DB::raw('MAX(Cost) as max_cost'),
            DB::raw('SUM(Cost) as total_revenue')
        )->groupBy('Procedure_Name')->orderByDesc('total_revenue')->get();

        // Q9: Pending reminders
        $pendingReminders = Reminder::with(['appointment.patient'])
            ->where('Delivery_Status','Pending')
            ->orderBy('Schedule_Time')
            ->get();

        // Q11: Dentist workload summary
        $dentistWorkload = Dentist::with('staff')
            ->withCount([
                'appointments',
                'appointments as completed_appointments_count' => fn($q) => $q->where('Status','Completed'),
                'appointments as cancelled_appointments_count' => fn($q) => $q->where('Status','Cancelled'),
            ])->get()->sortByDesc('appointments_count');

        // Q12: Monthly appointment & revenue summary
        $monthly = Appointment::select(
            DB::raw('YEAR(Appt_Date) as year'),
            DB::raw('MONTH(Appt_Date) as month'),
            DB::raw('COUNT(*) as total'),
            DB::raw("SUM(CASE WHEN Status='Completed' THEN 1 ELSE 0 END) as completed"),
            DB::raw("SUM(CASE WHEN Status='Cancelled' THEN 1 ELSE 0 END) as cancelled")
        )->groupBy('year','month')->orderByDesc('year')->orderByDesc('month')->get();

        // Monthly revenue join
        $monthlyRevenue = Invoice::select(
            DB::raw('YEAR(invoices.created_at) as year'),
            DB::raw('MONTH(invoices.created_at) as month'),
            DB::raw('SUM(Total_Amt) as revenue')
        )->groupBy('year','month')->get()
        ->keyBy(fn($r) => $r->year . '-' . $r->month);

        $totalPatients    = Patient::count();
        $totalAppointments = Appointment::count();
        $totalRevenue      = Invoice::where('Status','Paid')->sum('Total_Amt');

        return view('reports.index', compact(
            'upcoming', 'revenueByDentist', 'unpaidInvoices',
            'procedureStats', 'pendingReminders', 'dentistWorkload',
            'monthly', 'monthlyRevenue',
            'totalPatients', 'totalAppointments', 'totalRevenue'
        ));
    }
}
