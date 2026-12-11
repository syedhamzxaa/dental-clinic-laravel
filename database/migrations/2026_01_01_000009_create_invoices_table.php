<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * INVOICE
     * INVOICE(Invoice_ID, Appointment_ID*, Total_Amt, Status)
     *
     * BR6: one invoice per appointment max (unique FK); Total_Amt > 0
     * enforced at the application layer via validation rules.
     */
    public function up(): void
{
    Schema::create('invoices', function (Blueprint $table) {
        $table->id('Invoice_ID');
        $table->unsignedBigInteger('Appointment_ID')->unique();
        $table->decimal('Total_Amt', 10, 2);
        $table->enum('Status', ['Unpaid', 'Paid', 'Partial'])->default('Unpaid');
        $table->timestamps();

        // Paste the foreign key code here
        $table->foreign('Appointment_ID')
              ->references('Appointment_ID')->on('appointments')
              ->onDelete('restrict')->onUpdate('cascade');
    });
}

    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};
