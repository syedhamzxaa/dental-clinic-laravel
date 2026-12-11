<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * DENTIST (subclass of STAFF)
     * DENTIST(Staff_ID*, License_Number, Specialization, Experience_Years, Status, Notes)
     *
     * BR13: License_Number must be unique; Specialization is exactly one of
     * the four allowed values.
     */
    public function up(): void
    {
        Schema::create('dentists', function (Blueprint $table) {
            $table->unsignedBigInteger('Staff_ID')->primary();
            $table->string('License_Number', 50)->unique();
            $table->enum('Specialization', [
                'General Dentist', 'Orthodontist', 'Endodontist', 'Periodontist',
            ]);
            $table->unsignedInteger('Experience_Years')->default(0);
            $table->enum('Status', ['Active', 'Inactive'])->default('Active');
            $table->text('Notes')->nullable();
            $table->timestamps();

            $table->foreign('Staff_ID')
                ->references('Staff_ID')->on('staff')
                ->onDelete('cascade')->onUpdate('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dentists');
    }
};
