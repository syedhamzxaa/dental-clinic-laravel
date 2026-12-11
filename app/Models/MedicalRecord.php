<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * MEDICAL_RECORD
 *
 * MEDICAL_RECORD(Record_ID, Appointment_ID*, Dentist_ID*, Patient_ID*,
 *                Visit_Date, Clinical_Notes, X_File_References)
 *
 * BR8: an appointment may result in zero or one medical record; the record
 * must reference exactly one appointment, dentist, and patient.
 */
class MedicalRecord extends Model
{
    use HasFactory;

    protected $table = 'medical_records';

    protected $primaryKey = 'Record_ID';

    public $timestamps = true;

    protected $fillable = [
        'Appointment_ID',
        'Dentist_ID',
        'Patient_ID',
        'Visit_Date',
        'Clinical_Notes',
        'X_File_References',
    ];

    protected $casts = [
        'Visit_Date' => 'date',
    ];

    public function appointment()
    {
        return $this->belongsTo(Appointment::class, 'Appointment_ID', 'Appointment_ID');
    }

    public function dentist()
    {
        return $this->belongsTo(Dentist::class, 'Dentist_ID', 'Staff_ID');
    }

    public function patient()
    {
        return $this->belongsTo(Patient::class, 'Patient_ID', 'Patient_ID');
    }

    public function treatmentPlans()
    {
        return $this->hasMany(TreatmentPlan::class, 'Record_ID', 'Record_ID');
    }

    public function prescriptions()
    {
        return $this->hasMany(Prescription::class, 'Record_ID', 'Record_ID');
    }
}
