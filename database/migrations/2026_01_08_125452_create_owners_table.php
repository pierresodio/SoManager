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
        Schema::create('Owners', function (Blueprint $table) {
            // id_owner INT IDENTITY(1,1) PRIMARY KEY
            $table->id('id_owner'); 
            
            $table->string('family_name', 50);
            $table->string('first_name', 50);
            $table->string('middle_name', 50);
            
            // email VARCHAR(150) UNIQUE (nullable car pas de NOT NULL dans votre SQL)
            $table->string('email', 150)->unique()->nullable();
            
            $table->string('telephone', 20)->nullable();
            
            // adresse TEXT 
            // En SQL Server, Laravel traduit 'text' en 'nvarchar(max)'
            $table->text('adresse')->nullable(); 
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('owners');
    }
};
