<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * PRESCRIPTION
 *
 * PRESCRIPTION(Prescription_ID, Record_ID*, Medication_Name,
 *              Dosage_Instruction, Duration_Days, Issue_Date)
 *
 * BR11: belongs to exactly one medical record; Duration_Days > 0;
 * Issue_Date must not be in the future.
 */
class Prescription extends Model
{
    use HasFactory;

    protected $table = 'prescriptions';

    protected $primaryKey = 'Prescription_ID';

    public $timestamps = true;

    protected $fillable = [
        'Record_ID',
        'Medication_Name',
        'Dosage_Instruction',
        'Duration_Days',
        'Issue_Date',
    ];

    protected $casts = [
        'Issue_Date' => 'date',
        'Duration_Days' => 'integer',
    ];

    public function medicalRecord()
    {
        return $this->belongsTo(MedicalRecord::class, 'Record_ID', 'Record_ID');
    }
}
