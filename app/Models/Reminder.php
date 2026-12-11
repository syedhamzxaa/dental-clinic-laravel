<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reminder extends Model
{
    protected $table      = 'reminders';
    protected $primaryKey = 'Reminder_ID';

    // FIX: Added status and all columns to fillable
    protected $fillable = [
        'Appointment_ID',
        'Reminder_Type',
        'Schedule_Time',
        'Sent_Time',
        'Delivery_Status',
        'status',
    ];

    protected $casts = [
        'Schedule_Time' => 'datetime',
        'Sent_Time'     => 'datetime',
    ];

    // Constant used in the create view
    const TYPES = ['SMS', 'Email'];

    public function appointment()
    {
        return $this->belongsTo(Appointment::class, 'Appointment_ID', 'Appointment_ID');
    }
}
