<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TreatmentProcedure extends Model
{
    protected $table      = 'treatment_procedures';
    protected $primaryKey = 'Procedure_ID';

    protected $fillable = [
        'Plan_ID',
        'Procedure_Code',
        'Procedure_Name',
        'Cost',
        'Tooth_Number',
    ];

    protected $casts = [
        'Cost'         => 'decimal:2',
        'Tooth_Number' => 'integer',
    ];

    // Relationship back to its plan
    public function treatmentPlan()
    {
        return $this->belongsTo(TreatmentPlan::class, 'Plan_ID', 'Plan_ID');
    }
}
