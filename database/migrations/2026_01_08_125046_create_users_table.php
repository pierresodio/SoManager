<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('Users', function (Blueprint $table) {
            $table->id('id_user'); // IDENTITY(1,1) PRIMARY KEY
            
            $table->foreignId('id_employee')
              ->nullable()
              ->constrained('Employees', 'id_employee') // Cible la table et la colonne
              ->onDelete('set null');

            $table->string('login', 50)->unique();
            $table->string('psw', 255);
            $table->string('role', 100)->nullable();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};


