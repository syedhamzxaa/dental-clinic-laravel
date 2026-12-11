<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * AVAILABILITY_SLOT
     * AVAILABILITY_SLOT(Slot_ID, Dentist_ID*, Work_Date, Start_Time, End_Time, Is_Booked)
     *
     * BR12: End_Time must be after Start_Time (checked at app level + DB
     * check constraint where supported).
     */
    public function up(): void
    {
        Schema::create('availability_slots', function (Blueprint $table) {
            $table->id('Slot_ID');
            $table->unsignedBigInteger('Dentist_ID');
            $table->date('Work_Date');
            $table->time('Start_Time');
            $table->time('End_Time');
            $table->boolean('Is_Booked')->default(false);
            $table->timestamps();

            $table->foreign('Dentist_ID')
                ->references('Staff_ID')->on('dentists')
                ->onDelete('cascade')->onUpdate('cascade');

            $table->index(['Dentist_ID', 'Work_Date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('availability_slots');
    }
};
