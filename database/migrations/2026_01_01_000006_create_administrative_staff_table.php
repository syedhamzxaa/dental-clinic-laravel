<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * ADMINISTRATIVE_STAFF (subclass of STAFF)
     * ADMINISTRATIVE_STAFF(Staff_ID*, Shift_Type, Job_Title)
     */
    public function up(): void
    {
        Schema::create('administrative_staff', function (Blueprint $table) {
            $table->unsignedBigInteger('Staff_ID')->primary();
            $table->enum('Shift_Type', ['Morning', 'Evening', 'Night']);
            $table->string('Job_Title', 100);
            $table->timestamps();

            $table->foreign('Staff_ID')
                ->references('Staff_ID')->on('staff')
                ->onDelete('cascade')->onUpdate('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('administrative_staff');
    }
};
