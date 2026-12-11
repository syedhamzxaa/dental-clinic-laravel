<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * STAFF (subclass of USER)
     * STAFF(Staff_ID*, User_ID*, First_Name, Last_Name, Email, Hire_Date, Salary)
     *
     * Staff_ID is BOTH the primary key and a foreign key to users.User_ID.
     */
    public function up(): void
    {
        Schema::create('staff', function (Blueprint $table) {
            $table->unsignedBigInteger('Staff_ID')->primary();
            $table->string('First_Name', 50);
            $table->string('Last_Name', 50);
            $table->string('Email', 100)->nullable();
            $table->date('Hire_Date');
            $table->decimal('Salary', 10, 2);
            $table->timestamps();

            $table->foreign('Staff_ID')
                ->references('User_ID')->on('users')
                ->onDelete('cascade')->onUpdate('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('staff');
    }
};
