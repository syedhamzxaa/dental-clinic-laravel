<?php

namespace Database\Seeders;

use App\Models\AdministrativeStaff;
use App\Models\Appointment;
use App\Models\AvailabilitySlot;
use App\Models\Dentist;
use App\Models\Invoice;
use App\Models\MedicalRecord;
use App\Models\Patient;
use App\Models\Prescription;
use App\Models\Reminder;
use App\Models\Staff;
use App\Models\TreatmentPlan;
use App\Models\TreatmentProcedure;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DentalClinicSeeder extends Seeder
{
    /**
     * Recreates the sample dataset from dental_clinic.sql so the app is
     * immediately usable after `php artisan migrate --seed`.
     *
     * All seeded accounts use the password: pass123
     */
    public function run(): void
    {
        // ------------------------------------------------------------
        // USERS  (User_ID 1-7)
        // ------------------------------------------------------------
        $ali = User::create([
            'Username' => 'ali.raza',
            'Password_Hash' => Hash::make('pass123'),
            'Role' => 'Patient',
        ]);

        $fatima = User::create([
            'Username' => 'fatima.khan',
            'Password_Hash' => Hash::make('pass123'),
            'Role' => 'Patient',
        ]);

        $zainab = User::create([
            'Username' => 'zainab.hussain',
            'Password_Hash' => Hash::make('pass123'),
            'Role' => 'Patient',
        ]);

        $drTariq = User::create([
            'Username' => 'dr.tariq',
            'Password_Hash' => Hash::make('pass123'),
            'Role' => 'Staff',
        ]);

        $drSara = User::create([
            'Username' => 'dr.sara',
            'Password_Hash' => Hash::make('pass123'),
            'Role' => 'Staff',
        ]);

        $adminJohn = User::create([
            'Username' => 'admin.john',
            'Password_Hash' => Hash::make('pass123'),
            'Role' => 'Staff',
        ]);

        $adminMaria = User::create([
            'Username' => 'admin.maria',
            'Password_Hash' => Hash::make('pass123'),
            'Role' => 'Staff',
        ]);

        // ------------------------------------------------------------
        // PATIENTS
        // ------------------------------------------------------------
        Patient::create([
            'Patient_ID' => $ali->User_ID,
            'First_Name' => 'Ali',
            'Last_Name' => 'Raza',
            'DOB' => '1990-03-15',
            'Phone' => '03001234567',
            'Email' => 'ali.raza@email.com',
            'Emergency_Contact' => 'Amina Raza – 03009876543',
        ]);

        Patient::create([
            'Patient_ID' => $fatima->User_ID,
            'First_Name' => 'Fatima',
            'Last_Name' => 'Khan',
            'DOB' => '1995-07-22',
            'Phone' => '03112345678',
            'Email' => 'fatima.khan@email.com',
            'Emergency_Contact' => 'Bilal Khan – 03111234567',
        ]);

        Patient::create([
            'Patient_ID' => $zainab->User_ID,
            'First_Name' => 'Zainab',
            'Last_Name' => 'Hussain',
            'DOB' => '2015-11-05',
            'Phone' => '03221234567',
            'Email' => 'zainab@email.com',
            'Emergency_Contact' => 'Nida Hussain – 03219876543',
        ]);

        // ------------------------------------------------------------
        // STAFF
        // ------------------------------------------------------------
        Staff::create([
            'Staff_ID' => $drTariq->User_ID,
            'First_Name' => 'Tariq',
            'Last_Name' => 'Mehmood',
            'Email' => 'tariq@clinic.com',
            'Hire_Date' => '2018-01-15',
            'Salary' => 120000.00,
        ]);

        Staff::create([
            'Staff_ID' => $drSara->User_ID,
            'First_Name' => 'Sara',
            'Last_Name' => 'Ahmed',
            'Email' => 'sara@clinic.com',
            'Hire_Date' => '2019-06-01',
            'Salary' => 110000.00,
        ]);

        Staff::create([
            'Staff_ID' => $adminJohn->User_ID,
            'First_Name' => 'John',
            'Last_Name' => 'Malik',
            'Email' => 'john@clinic.com',
            'Hire_Date' => '2020-03-10',
            'Salary' => 55000.00,
        ]);

        Staff::create([
            'Staff_ID' => $adminMaria->User_ID,
            'First_Name' => 'Maria',
            'Last_Name' => 'Siddiqui',
            'Email' => 'maria@clinic.com',
            'Hire_Date' => '2021-09-01',
            'Salary' => 50000.00,
        ]);

        // ------------------------------------------------------------
        // DENTISTS
        // ------------------------------------------------------------
        $dentistTariq = Dentist::create([
            'Staff_ID' => $drTariq->User_ID,
            'License_Number' => 'LIC-10045',
            'Specialization' => 'Endodontist',
            'Experience_Years' => 8,
            'Status' => 'Active',
        ]);

        $dentistSara = Dentist::create([
            'Staff_ID' => $drSara->User_ID,
            'License_Number' => 'LIC-20088',
            'Specialization' => 'Orthodontist',
            'Experience_Years' => 5,
            'Status' => 'Active',
        ]);

        // ------------------------------------------------------------
        // ADMINISTRATIVE STAFF
        // ------------------------------------------------------------
        AdministrativeStaff::create([
            'Staff_ID' => $adminJohn->User_ID,
            'Shift_Type' => 'Morning',
            'Job_Title' => 'Receptionist',
        ]);

        AdministrativeStaff::create([
            'Staff_ID' => $adminMaria->User_ID,
            'Shift_Type' => 'Evening',
            'Job_Title' => 'Office Manager',
        ]);

        // ------------------------------------------------------------
        // AVAILABILITY SLOTS
        // ------------------------------------------------------------
        $slot1 = AvailabilitySlot::create([
            'Dentist_ID' => $dentistTariq->Staff_ID,
            'Work_Date' => '2026-06-10',
            'Start_Time' => '09:00',
            'End_Time' => '09:30',
            'Is_Booked' => false,
        ]);

        $slot2 = AvailabilitySlot::create([
            'Dentist_ID' => $dentistTariq->Staff_ID,
            'Work_Date' => '2026-06-10',
            'Start_Time' => '10:00',
            'End_Time' => '10:30',
            'Is_Booked' => false,
        ]);

        $slot3 = AvailabilitySlot::create([
            'Dentist_ID' => $dentistTariq->Staff_ID,
            'Work_Date' => '2026-06-11',
            'Start_Time' => '09:00',
            'End_Time' => '09:30',
            'Is_Booked' => false,
        ]);

        $slot4 = AvailabilitySlot::create([
            'Dentist_ID' => $dentistSara->Staff_ID,
            'Work_Date' => '2026-06-10',
            'Start_Time' => '11:00',
            'End_Time' => '11:45',
            'Is_Booked' => false,
        ]);

        $slot5 = AvailabilitySlot::create([
            'Dentist_ID' => $dentistSara->Staff_ID,
            'Work_Date' => '2026-06-12',
            'Start_Time' => '14:00',
            'End_Time' => '14:45',
            'Is_Booked' => false,
        ]);

        // Some extra open slots so the booking demo has options.
        AvailabilitySlot::create([
            'Dentist_ID' => $dentistTariq->Staff_ID,
            'Work_Date' => '2026-06-15',
            'Start_Time' => '09:00',
            'End_Time' => '09:30',
            'Is_Booked' => false,
        ]);

        AvailabilitySlot::create([
            'Dentist_ID' => $dentistSara->Staff_ID,
            'Work_Date' => '2026-06-16',
            'Start_Time' => '13:00',
            'End_Time' => '13:45',
            'Is_Booked' => false,
        ]);

        // ------------------------------------------------------------
        // APPOINTMENTS  (creating these marks the related slot booked)
        // ------------------------------------------------------------
        $appt1 = Appointment::create([
            'Patient_ID' => $ali->User_ID,
            'Dentist_ID' => $dentistTariq->Staff_ID,
            'Slot_ID' => $slot1->Slot_ID,
            'Appt_Date' => '2026-06-10',
            'Start_Time' => '09:00',
            'End_Time' => '09:30',
            'Status' => 'Scheduled',
            'Notes' => 'Root canal follow-up',
        ]);
        $slot1->update(['Is_Booked' => true]);

        $appt2 = Appointment::create([
            'Patient_ID' => $fatima->User_ID,
            'Dentist_ID' => $dentistSara->Staff_ID,
            'Slot_ID' => $slot4->Slot_ID,
            'Appt_Date' => '2026-06-10',
            'Start_Time' => '11:00',
            'End_Time' => '11:45',
            'Status' => 'Scheduled',
            'Notes' => 'Braces tightening',
        ]);
        $slot4->update(['Is_Booked' => true]);

        $appt3 = Appointment::create([
            'Patient_ID' => $zainab->User_ID,
            'Dentist_ID' => $dentistTariq->Staff_ID,
            'Slot_ID' => $slot3->Slot_ID,
            'Appt_Date' => '2026-06-11',
            'Start_Time' => '09:00',
            'End_Time' => '09:30',
            'Status' => 'Scheduled',
            'Notes' => 'Extraction consultation',
        ]);
        $slot3->update(['Is_Booked' => true]);

        // Advance appointment 1 through its lifecycle for the demo.
        $appt1->update(['Status' => 'Confirmed']);
        $appt1->update(['Status' => 'Completed']);

        // Create a Completed appointment without an invoice or medical record for testing
        $appt4 = Appointment::create([
            'Patient_ID' => $ali->User_ID,
            'Dentist_ID' => $dentistTariq->Staff_ID,
            'Slot_ID' => $slot2->Slot_ID,
            'Appt_Date' => '2026-06-10',
            'Start_Time' => '10:00',
            'End_Time' => '10:30',
            'Status' => 'Completed',
            'Notes' => 'Routine scaling and polishing',
        ]);
        $slot2->update(['Is_Booked' => true]);

        // ------------------------------------------------------------
        // INVOICE (only for the completed appointment)
        // ------------------------------------------------------------
        Invoice::create([
            'Appointment_ID' => $appt1->Appointment_ID,
            'Total_Amt' => 8500.00,
            'Status' => 'Paid',
        ]);

        // ------------------------------------------------------------
        // REMINDERS
        // ------------------------------------------------------------
        Reminder::create([
            'Appointment_ID' => $appt2->Appointment_ID,
            'Reminder_Type' => 'SMS',
            'Schedule_Time' => '2026-06-09 10:00:00',
            'Delivery_Status' => 'Pending',
        ]);

        Reminder::create([
            'Appointment_ID' => $appt2->Appointment_ID,
            'Reminder_Type' => 'Email',
            'Schedule_Time' => '2026-06-09 12:00:00',
            'Delivery_Status' => 'Pending',
        ]);

        Reminder::create([
            'Appointment_ID' => $appt3->Appointment_ID,
            'Reminder_Type' => 'SMS',
            'Schedule_Time' => '2026-06-10 08:00:00',
            'Delivery_Status' => 'Pending',
        ]);

        // ------------------------------------------------------------
        // MEDICAL RECORD
        // ------------------------------------------------------------
        $record1 = MedicalRecord::create([
            'Appointment_ID' => $appt1->Appointment_ID,
            'Dentist_ID' => $dentistTariq->Staff_ID,
            'Patient_ID' => $ali->User_ID,
            'Visit_Date' => '2026-06-10',
            'Clinical_Notes' => 'Root canal completed on tooth 16. No complications.',
            'X_File_References' => 'xrays/ali_raza_periapical_2026.jpg',
        ]);

        // ------------------------------------------------------------
        // TREATMENT PLAN
        // ------------------------------------------------------------
        $plan1 = TreatmentPlan::create([
            'Record_ID' => $record1->Record_ID,
            'Diagnosis' => 'Periapical abscess on tooth 16 requiring root canal treatment.',
            'Status' => 'Completed',
            'Creation_Date' => '2026-06-01',
        ]);

        // ------------------------------------------------------------
        // TREATMENT PROCEDURES
        // ------------------------------------------------------------
        TreatmentProcedure::create([
            'Plan_ID' => $plan1->Plan_ID,
            'Procedure_Code' => 'RCT-001',
            'Procedure_Name' => 'Root Canal Treatment',
            'Cost' => 7000.00,
            'Tooth_Number' => 16,
        ]);

        TreatmentProcedure::create([
            'Plan_ID' => $plan1->Plan_ID,
            'Procedure_Code' => 'CAP-001',
            'Procedure_Name' => 'Porcelain Crown Fitting',
            'Cost' => 1500.00,
            'Tooth_Number' => 16,
        ]);

        // ------------------------------------------------------------
        // PRESCRIPTIONS
        // ------------------------------------------------------------
        Prescription::create([
            'Record_ID' => $record1->Record_ID,
            'Medication_Name' => 'Amoxicillin',
            'Dosage_Instruction' => '500mg – three times daily after meals',
            'Duration_Days' => 5,
            'Issue_Date' => '2026-06-01',
        ]);

        Prescription::create([
            'Record_ID' => $record1->Record_ID,
            'Medication_Name' => 'Ibuprofen',
            'Dosage_Instruction' => '400mg – twice daily with food',
            'Duration_Days' => 3,
            'Issue_Date' => '2026-06-01',
        ]);

        $this->command->info('Dental Clinic sample data seeded successfully.');
        $this->command->info('All demo accounts use password: pass123');
    }
}
