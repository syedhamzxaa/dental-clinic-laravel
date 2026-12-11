<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * DENTIST (subclass of STAFF)
 *
 * DENTIST(Staff_ID*, License_Number, Specialization, Experience_Years, Status, Notes)
 * Staff_ID is both PK and FK -> STAFF.Staff_ID.
 *
 * BR13: Each DENTIST must hold a valid, unique License_Number and exactly
 * one Specialization (General Dentist, Orthodontist, Endodontist, Periodontist).
 */
class Dentist extends Model
{
    use HasFactory;

    protected $table = 'dentists';

    protected $primaryKey = 'Staff_ID';

    public $incrementing = false; // shares STAFF's id

    public $timestamps = true;

    public const SPECIALIZATIONS = [
        'General Dentist',
        'Orthodontist',
        'Endodontist',
        'Periodontist',
    ];

    public const STATUSES = ['Active', 'Inactive'];

    protected $fillable = [
        'Staff_ID',
        'License_Number',
        'Specialization',
        'Experience_Years',
        'Status',
        'Notes',
    ];

    protected $casts = [
        'Experience_Years' => 'integer',
    ];

    public function staff()
    {
        return $this->belongsTo(Staff::class, 'Staff_ID', 'Staff_ID');
    }

    public function availabilitySlots()
    {
        return $this->hasMany(AvailabilitySlot::class, 'Dentist_ID', 'Staff_ID');
    }

    public function appointments()
    {
        return $this->hasMany(Appointment::class, 'Dentist_ID', 'Staff_ID');
    }

    public function medicalRecords()
    {
        return $this->hasMany(MedicalRecord::class, 'Dentist_ID', 'Staff_ID');
    }
}
