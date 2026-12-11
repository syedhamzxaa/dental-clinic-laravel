<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * PRESCRIPTION
     * PRESCRIPTION(Prescription_ID, Record_ID*, Medication_Name,
     *              Dosage_Instruction, Duration_Days, Issue_Date)
     *
     * BR11: Duration_Days > 0; Issue_Date must not be a future date
     * (enforced at the application layer).
     */
    public function up(): void
    {
        Schema::create('prescriptions', function (Blueprint $table) {
            $table->id('Prescription_ID');
            $table->unsignedBigInteger('Record_ID');
            $table->string('Medication_Name', 100);
            $table->text('Dosage_Instruction');
            $table->unsignedInteger('Duration_Days');
            $table->date('Issue_Date');
            $table->timestamps();

            $table->foreign('Record_ID')
                ->references('Record_ID')->on('medical_records')
                ->onDelete('cascade')->onUpdate('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prescriptions');
    }
};
