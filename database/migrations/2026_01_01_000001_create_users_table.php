<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * USER (superclass)
     * USER(User_ID, Username, Password_Hash, Role)
     *
     * BR1: Role must be 'Patient' or 'Staff' (Total, Disjoint specialization).
     */
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id('User_ID');
            $table->string('Username', 50)->unique();
            $table->string('Password_Hash');
            // In your database/migrations/xxxx_create_users_table.php
$table->enum('Role', ['Patient', 'Staff', 'Admin']);
            $table->rememberToken();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
