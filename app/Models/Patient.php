<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * PATIENT (subclass of USER)
 *
 * PATIENT(Patient_ID*, User_ID*, First_Name, Last_Name, DOB, Phone, Email, Emergency_Contact)
 * Patient_ID is both PK and FK -> USER.User_ID (shared primary key).
 */
class Patient extends Model
{
    use HasFactory;

    protected $table = 'patients';

    protected $primaryKey = 'Patient_ID';

    public $incrementing = false; // shares USER's id

    public $timestamps = true;

    protected $fillable = [
        'Patient_ID',
        'First_Name',
        'Last_Name',
        'DOB',
        'Phone',
        'Email',
        'Emergency_Contact',
    ];

    protected $casts = [
        'DOB' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'Patient_ID', 'User_ID');
    }

    /**
     * BR3/BR4: A patient may book zero or many appointments.
     */
    public function appointments()
    {
        return $this->hasMany(Appointment::class, 'Patient_ID', 'Patient_ID');
    }

    /**
     * BR8: medical records linked directly to patient for fast access.
     */
    public function medicalRecords()
    {
        return $this->hasMany(MedicalRecord::class, 'Patient_ID', 'Patient_ID');
    }

    public function getFullNameAttribute(): string
    {
        return "{$this->First_Name} {$this->Last_Name}";
    }
}
