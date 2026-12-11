<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * AVAILABILITY_SLOT
 *
 * AVAILABILITY_SLOT(Slot_ID, Dentist_ID*, Work_Date, Start_Time, End_Time, Is_Booked)
 *
 * BR5/BR12: A dentist may have many slots; each slot belongs to exactly one
 * dentist. A slot whose Is_Booked = true must never be assigned to a new
 * appointment (enforced in AppointmentController + DB constraint check).
 */
class AvailabilitySlot extends Model
{
    use HasFactory;

    protected $table = 'availability_slots';

    protected $primaryKey = 'Slot_ID';

    public $timestamps = true;

    protected $fillable = [
        'Dentist_ID',
        'Work_Date',
        'Start_Time',
        'End_Time',
        'Is_Booked',
    ];

    protected $casts = [
        'Work_Date' => 'date',
        'Is_Booked' => 'boolean',
    ];

    public function dentist()
    {
        return $this->belongsTo(Dentist::class, 'Dentist_ID', 'Staff_ID');
    }

    public function appointment()
    {
        return $this->hasOne(Appointment::class, 'Slot_ID', 'Slot_ID');
    }
}
