<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * ADMINISTRATIVE_STAFF (subclass of STAFF)
 *
 * ADMINISTRATIVE_STAFF(Staff_ID*, Shift_Type, Job_Title)
 * Staff_ID is both PK and FK -> STAFF.Staff_ID.
 */
class AdministrativeStaff extends Model
{
    use HasFactory;

    protected $table = 'administrative_staff';

    protected $primaryKey = 'Staff_ID';

    public $incrementing = false; // shares STAFF's id

    public $timestamps = true;

    public const SHIFT_TYPES = ['Morning', 'Evening', 'Night'];

    protected $fillable = [
        'Staff_ID',
        'Shift_Type',
        'Job_Title',
    ];

    public function staff()
    {
        return $this->belongsTo(Staff::class, 'Staff_ID', 'Staff_ID');
    }
}
