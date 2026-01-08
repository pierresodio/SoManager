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
        // On précise le schéma 'dbo' si nécessaire, sinon 'Employees' suffit
        Schema::create('Employees', function (Blueprint $table) {
            // id_employee INT IDENTITY(1,1) PRIMARY KEY
            $table->id('id_employee'); 
            
            // family_name VARCHAR(50) NOT NULL
            $table->string('family_name', 50); 
            
            // first_name VARCHAR(50) NOT NULL
            $table->string('first_name', 50);
            
            // middle_name VARCHAR(50) NOT NULL
            $table->string('middle_name', 50);
            
            // poste VARCHAR(50)
            $table->string('poste', 50)->nullable();
            
            // email VARCHAR(150) UNIQUE NOT NULL
            $table->string('email', 150)->unique();
            
            // telephone VARCHAR(20)
            $table->string('telephone', 20)->nullable();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('Employees');
    }
};
