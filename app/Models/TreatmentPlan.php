<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * TREATMENT_PLAN
 *
 * TREATMENT_PLAN(Plan_ID, Record_ID*, Diagnosis, Status, Creation_Date)
 *
 * BR9: a medical record may lead to one or many treatment plans; each plan
 * belongs to exactly one medical record.
 */
class TreatmentPlan extends Model
{
    use HasFactory;

    protected $table = 'treatment_plans';

    protected $primaryKey = 'Plan_ID';

    public $timestamps = true;

    public const STATUSES = ['Pending', 'In Progress', 'Completed', 'Cancelled'];

    protected $fillable = [
        'Record_ID',
        'Diagnosis',
        'Status',
        'Creation_Date',
    ];

    protected $casts = [
        'Creation_Date' => 'date',
    ];

    public function medicalRecord()
    {
        return $this->belongsTo(MedicalRecord::class, 'Record_ID', 'Record_ID');
    }

    public function procedures()
    {
        return $this->hasMany(TreatmentProcedure::class, 'Plan_ID', 'Plan_ID');
    }

    public function getTotalCostAttribute()
    {
        return $this->procedures->sum('Cost');
    }
}
