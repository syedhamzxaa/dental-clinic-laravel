<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reminders', function (Blueprint $table) {
            $table->id('Reminder_ID');
            $table->unsignedBigInteger('Appointment_ID');
            $table->enum('Reminder_Type', ['SMS', 'Email']);
            $table->dateTime('Schedule_Time');
            $table->dateTime('Sent_Time')->nullable();
            $table->enum('Delivery_Status', ['Pending', 'Sent', 'Failed'])->default('Pending');
            $table->string('status', 20)->default('Active'); // FIX: status column added here, not in separate migration
            $table->timestamps();

            $table->foreign('Appointment_ID')
                ->references('Appointment_ID')->on('appointments')
                ->onDelete('cascade')->onUpdate('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reminders');
    }
};
