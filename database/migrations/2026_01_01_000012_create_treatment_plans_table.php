<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * TREATMENT_PLAN
     * TREATMENT_PLAN(Plan_ID, Record_ID*, Diagnosis, Status, Creation_Date)
     *
     * BR9: a medical record may lead to one or many treatment plans.
     */
    public function up(): void
    {
        Schema::create('treatment_plans', function (Blueprint $table) {
            $table->id('Plan_ID');
            $table->unsignedBigInteger('Record_ID');
            $table->text('Diagnosis');
            $table->enum('Status', ['Pending', 'In Progress', 'Completed', 'Cancelled'])
                ->default('Pending');
            $table->date('Creation_Date');
            $table->timestamps();

            $table->foreign('Record_ID')
                ->references('Record_ID')->on('medical_records')
                ->onDelete('cascade')->onUpdate('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('treatment_plans');
    }
};
