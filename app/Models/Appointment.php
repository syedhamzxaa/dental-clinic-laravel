<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * APPOINTMENT
 *
 * APPOINTMENT(Appointment_ID, Patient_ID*, Dentist_ID*, Slot_ID*, Appt_Date,
 *             Start_Time, End_Time, Status, Notes)
 *
 * BR15: Status lifecycle -> Scheduled -> Confirmed -> Completed | Cancelled.
 * Cancelled/Completed are terminal states (enforced in controller).
 */
class Appointment extends Model
{
    use HasFactory;

    protected $table = 'appointments';

    protected $primaryKey = 'Appointment_ID';

    public $timestamps = true;

    public const STATUSES = ['Scheduled', 'Confirmed', 'Completed', 'Cancelled'];

    /**
     * Valid forward transitions for BR15 lifecycle enforcement.
     */
    public const TRANSITIONS = [
        'Scheduled' => ['Confirmed', 'Cancelled'],
        'Confirmed' => ['Completed', 'Cancelled'],
        'Completed' => [],
        'Cancelled' => [],
    ];

    protected $fillable = [
        'Patient_ID',
        'Dentist_ID',
        'Slot_ID',
        'Appt_Date',
        'Start_Time',
        'End_Time',
        'Status',
        'Notes',
    ];

    protected $casts = [
        'Appt_Date' => 'date',
    ];

    public function patient()
    {
        return $this->belongsTo(Patient::class, 'Patient_ID', 'Patient_ID');
    }

    public function dentist()
    {
        return $this->belongsTo(Dentist::class, 'Dentist_ID', 'Staff_ID');
    }

    public function slot()
    {
        return $this->belongsTo(AvailabilitySlot::class, 'Slot_ID', 'Slot_ID');
    }

    public function invoice()
    {
        return $this->hasOne(Invoice::class, 'Appointment_ID', 'Appointment_ID');
    }

    public function reminders()
    {
        return $this->hasMany(Reminder::class, 'Appointment_ID', 'Appointment_ID');
    }

    public function medicalRecord()
    {
        return $this->hasOne(MedicalRecord::class, 'Appointment_ID', 'Appointment_ID');
    }

    /**
     * BR15: can the appointment legally move to $newStatus?
     */
    public function canTransitionTo(string $newStatus): bool
    {
        return in_array($newStatus, self::TRANSITIONS[$this->Status] ?? [], true);
    }
}
