<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * PATIENT (subclass of USER)
     * PATIENT(Patient_ID*, User_ID*, First_Name, Last_Name, DOB, Phone, Email, Emergency_Contact)
     *
     * Patient_ID is BOTH the primary key and a foreign key to users.User_ID
     * (shared-key subclass mapping for the Total/Disjoint USER specialization).
     *
     * BR14: Emergency_Contact is mandatory.
     */
    public function up(): void
    {
        Schema::create('patients', function (Blueprint $table) {
            $table->unsignedBigInteger('Patient_ID')->primary();
            $table->string('First_Name', 50);
            $table->string('Last_Name', 50);
            $table->date('DOB');
            $table->string('Phone', 20);
            $table->string('Email', 100)->nullable();
            $table->string('Emergency_Contact', 150);
            $table->timestamps();

            $table->foreign('Patient_ID')
                ->references('User_ID')->on('users')
                ->onDelete('cascade')->onUpdate('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('patients');
    }
};
