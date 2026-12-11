<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * TREATMENT_PROCEDURE (weak entity; composite key Plan_ID + Procedure_Code
     * in the EERD, implemented here with a surrogate PK + composite unique
     * index to preserve that constraint)
     * TREATMENT_PROCEDURE(Plan_ID*, Procedure_Code, Procedure_Name, Cost, Tooth_Number)
     *
     * BR10: a plan must include one or many procedures; Tooth_Number 1-32.
     */
    public function up(): void
    {
        Schema::create('treatment_procedures', function (Blueprint $table) {
            $table->id('Procedure_ID');
            $table->unsignedBigInteger('Plan_ID');
            $table->string('Procedure_Code', 20);
            $table->string('Procedure_Name', 100);
            $table->decimal('Cost', 10, 2);
            $table->unsignedTinyInteger('Tooth_Number')->nullable();
            $table->timestamps();

            $table->foreign('Plan_ID')
                ->references('Plan_ID')->on('treatment_plans')
                ->onDelete('cascade')->onUpdate('cascade');

            $table->unique(['Plan_ID', 'Procedure_Code']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('treatment_procedures');
    }
};
