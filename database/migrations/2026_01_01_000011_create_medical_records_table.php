<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * MEDICAL_RECORD
     * MEDICAL_RECORD(Record_ID, Appointment_ID*, Dentist_ID*, Patient_ID*,
     *                Visit_Date, Clinical_Notes, X_File_References)
     *
     * BR8: one record per appointment max (unique FK); always linked to
     * exactly one dentist and one patient.
     */
    public function up(): void
    {
        Schema::create('medical_records', function (Blueprint $table) {
            $table->id('Record_ID');
            $table->unsignedBigInteger('Appointment_ID')->unique();
            $table->unsignedBigInteger('Dentist_ID');
            $table->unsignedBigInteger('Patient_ID');
            $table->date('Visit_Date');
            $table->text('Clinical_Notes')->nullable();
            $table->text('X_File_References')->nullable();
            $table->timestamps();

            $table->foreign('Appointment_ID')
                ->references('Appointment_ID')->on('appointments')
                ->onDelete('restrict')->onUpdate('cascade');

            $table->foreign('Dentist_ID')
                ->references('Staff_ID')->on('dentists')
                ->onDelete('restrict')->onUpdate('cascade');

            $table->foreign('Patient_ID')
                ->references('Patient_ID')->on('patients')
                ->onDelete('restrict')->onUpdate('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('medical_records');
    }
};
