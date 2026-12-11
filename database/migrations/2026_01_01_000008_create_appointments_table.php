<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * APPOINTMENT
     * APPOINTMENT(Appointment_ID, Patient_ID*, Dentist_ID*, Slot_ID*, Appt_Date,
     *             Start_Time, End_Time, Status, Notes)
     *
     * BR5: Slot_ID is unique (1-to-1 with AVAILABILITY_SLOT).
     * BR15: Status lifecycle Scheduled -> Confirmed -> Completed | Cancelled.
     */
    public function up(): void
    {
        Schema::create('appointments', function (Blueprint $table) {
            $table->id('Appointment_ID');
            $table->unsignedBigInteger('Patient_ID');
            $table->unsignedBigInteger('Dentist_ID');
            $table->unsignedBigInteger('Slot_ID')->unique();
            $table->date('Appt_Date');
            $table->time('Start_Time');
            $table->time('End_Time');
            $table->enum('Status', ['Scheduled', 'Confirmed', 'Completed', 'Cancelled'])
                ->default('Scheduled');
            $table->text('Notes')->nullable();
            $table->timestamps();

            $table->foreign('Patient_ID')
                ->references('Patient_ID')->on('patients')
                ->onDelete('restrict')->onUpdate('cascade');

            $table->foreign('Dentist_ID')
                ->references('Staff_ID')->on('dentists')
                ->onDelete('restrict')->onUpdate('cascade');

            $table->foreign('Slot_ID')
                ->references('Slot_ID')->on('availability_slots')
                ->onDelete('restrict')->onUpdate('cascade');

            $table->index(['Appt_Date', 'Status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('appointments');
    }
};
