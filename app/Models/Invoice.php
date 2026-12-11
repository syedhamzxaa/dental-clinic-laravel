<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * INVOICE
 *
 * INVOICE(Invoice_ID, Appointment_ID*, Total_Amt, Status)
 *
 * BR6: An appointment may generate zero or one invoice, only upon
 * completion. Total_Amt must be > 0.
 */
class Invoice extends Model
{
    use HasFactory;

    protected $table = 'invoices';

    protected $primaryKey = 'Invoice_ID';

    public $timestamps = true;

    public const STATUSES = ['Unpaid', 'Paid', 'Partial'];

    protected $fillable = [
        'Appointment_ID',
        'Total_Amt',
        'Status',
    ];

    protected $casts = [
        'Total_Amt' => 'decimal:2',
    ];

    public function appointment()
    {
        return $this->belongsTo(Appointment::class, 'Appointment_ID', 'Appointment_ID');
    }
}
