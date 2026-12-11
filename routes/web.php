<?php

use App\Http\Controllers\AdminStaffController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AvailabilitySlotController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DentistController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\MedicalRecordController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\PrescriptionController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ReminderController;
use App\Http\Controllers\TreatmentPlanController;
use App\Http\Controllers\TreatmentProcedureController;
use Illuminate\Support\Facades\Route;

// Root redirect
Route::get('/', fn () => redirect()->route('login'));

// Guest routes (login / register)
Route::middleware('guest')->group(function () {
    Route::get('/login',    [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login',   [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register',[AuthController::class, 'register'])->name('register.post');
});

// All authenticated routes
Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Patients — Admin staff manage the full record; dentists may only
    // look patients up (read-only) for clinical context.
    Route::middleware('role:Admin')->group(function () {
        Route::get('/patients/create', [PatientController::class, 'create'])->name('patients.create');
        Route::post('/patients', [PatientController::class, 'store'])->name('patients.store');
        Route::get('/patients/{patient}/edit', [PatientController::class, 'edit'])->name('patients.edit');
        Route::patch('/patients/{patient}', [PatientController::class, 'update'])->name('patients.update');
        Route::delete('/patients/{patient}', [PatientController::class, 'destroy'])->name('patients.destroy');
    });
    Route::middleware('role:Admin,Dentist')->group(function () {
        Route::get('/patients', [PatientController::class, 'index'])->name('patients.index');
        Route::get('/patients/{patient}', [PatientController::class, 'show'])->name('patients.show');
    });

    // Dentists & Admin Staff directories (Admin only — this is HR/roster management)
    Route::middleware('role:Admin')->group(function () {
        Route::resource('dentists', DentistController::class);
        Route::resource('admin-staff', AdminStaffController::class)
            ->parameters(['admin-staff' => 'adminStaff']);
        // Reminders (Admin only)
        Route::resource('reminders', ReminderController::class)
            ->only(['index', 'create', 'store', 'destroy']);
        Route::patch('/reminders/{reminder}', [ReminderController::class, 'update'])
            ->name('reminders.update');
    });

    // Availability Slots — a dentist manages only their own schedule;
    // admin staff can manage the schedule for any dentist.
    Route::middleware('role:Dentist,Admin')->group(function () {
        Route::resource('slots', AvailabilitySlotController::class)
            ->only(['index', 'create', 'store', 'destroy']);
    });

    // Appointments
    Route::get('/appointments', [AppointmentController::class, 'index'])->name('appointments.index');
    Route::get('/appointments/book', [AppointmentController::class, 'create'])->name('appointments.create');
    Route::post('/appointments', [AppointmentController::class, 'store'])->name('appointments.store');
    Route::get('/appointments/{appointment}', [AppointmentController::class, 'show'])->name('appointments.show');
    Route::post('/appointments/{appointment}/cancel', [AppointmentController::class, 'cancel'])->name('appointments.cancel');
    Route::post('/appointments/{appointment}/status', [AppointmentController::class, 'updateStatus'])
        ->middleware('role:Dentist,Admin')->name('appointments.updateStatus');
    Route::get('/slots/available/{dentistId}', [AppointmentController::class, 'getSlots'])->name('slots.available');

    // Invoices — billing is an administrative-staff job; patients can only
    // view their own bills; dentists have no reason to touch invoices.
    Route::get('/invoices', [InvoiceController::class, 'index'])->name('invoices.index');
    Route::middleware('role:Admin')->group(function () {
        Route::get('/invoices/create', [InvoiceController::class, 'create'])->name('invoices.create');
        Route::post('/invoices', [InvoiceController::class, 'store'])->name('invoices.store');
        Route::patch('/invoices/{invoice}', [InvoiceController::class, 'update'])->name('invoices.update');
    });
    Route::get('/invoices/{invoice}', [InvoiceController::class, 'show'])->name('invoices.show');

    // Medical Records — only the treating dentist writes clinical notes
    // (per the ERD's "Writes" relationship). Admin staff and patients can
    // only read them.
    Route::get('/medical-records', [MedicalRecordController::class, 'index'])->name('medical-records.index');
    Route::middleware('role:Dentist')->group(function () {
        Route::get('/medical-records/create', [MedicalRecordController::class, 'create'])->name('medical-records.create');
        Route::post('/medical-records', [MedicalRecordController::class, 'store'])->name('medical-records.store');
        Route::get('/medical-records/{medicalRecord}/edit', [MedicalRecordController::class, 'edit'])->name('medical-records.edit');
        Route::patch('/medical-records/{medicalRecord}', [MedicalRecordController::class, 'update'])->name('medical-records.update');
    });
    Route::get('/medical-records/{medicalRecord}', [MedicalRecordController::class, 'show'])->name('medical-records.show');

    // Treatment Plans (Global Index; CRUD restricted to Dentist)
    Route::get('/treatment-plans', [TreatmentPlanController::class, 'index'])->name('treatment-plans.index');
    Route::middleware('role:Dentist')->group(function () {
        Route::get('/medical-records/{medicalRecord}/plans/create', [TreatmentPlanController::class, 'create'])->name('treatment-plans.create');
        Route::post('/medical-records/{medicalRecord}/plans', [TreatmentPlanController::class, 'store'])->name('treatment-plans.store');
        Route::get('/treatment-plans/{treatmentPlan}/edit', [TreatmentPlanController::class, 'edit'])->name('treatment-plans.edit');
        Route::patch('/treatment-plans/{treatmentPlan}', [TreatmentPlanController::class, 'update'])->name('treatment-plans.update');
        Route::delete('/treatment-plans/{treatmentPlan}', [TreatmentPlanController::class, 'destroy'])->name('treatment-plans.destroy');
    });

    // Treatment Procedures (Global Index; CRUD restricted to Dentist)
    Route::get('/treatment-procedures', [TreatmentProcedureController::class, 'index'])->name('treatment-procedures.index');
    Route::middleware('role:Dentist')->group(function () {
        Route::get('/treatment-plans/{treatmentPlan}/procedures/create', [TreatmentProcedureController::class, 'create'])->name('treatment-procedures.create');
        Route::post('/treatment-plans/{treatmentPlan}/procedures', [TreatmentProcedureController::class, 'store'])->name('treatment-procedures.store');
        Route::delete('/treatment-procedures/{treatmentProcedure}', [TreatmentProcedureController::class, 'destroy'])->name('treatment-procedures.destroy');
    });

    // Prescriptions (Global Index; CRUD restricted to Dentist)
    Route::get('/prescriptions', [PrescriptionController::class, 'index'])->name('prescriptions.index');
    Route::middleware('role:Dentist')->group(function () {
        Route::get('/medical-records/{medicalRecord}/prescriptions/create', [PrescriptionController::class, 'create'])->name('prescriptions.create');
        Route::post('/medical-records/{medicalRecord}/prescriptions', [PrescriptionController::class, 'store'])->name('prescriptions.store');
        Route::get('/prescriptions/{prescription}/edit', [PrescriptionController::class, 'edit'])->name('prescriptions.edit');
        Route::patch('/prescriptions/{prescription}', [PrescriptionController::class, 'update'])->name('prescriptions.update');
        Route::delete('/prescriptions/{prescription}', [PrescriptionController::class, 'destroy'])->name('prescriptions.destroy');
    });

    // Reports — business/clinic-wide analytics for administrative staff only.
    Route::middleware('role:Admin')->get('/reports', [ReportController::class, 'index'])->name('reports.index');
});
