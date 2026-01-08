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
        Schema::create('Clients', function (Blueprint $table) {
            // id_client INT IDENTITY(1,1) PRIMARY KEY
            $table->id('id_client'); 
            
            $table->string('family_name', 50);
            $table->string('first_name', 50);
            $table->string('middle_name', 50);
            
            $table->string('telephone', 20)->nullable();
            $table->string('email', 150)->unique()->nullable();
            $table->string('type_client', 50)->nullable();

            // budget_max DECIMAL(12, 2)
            $table->decimal('budget_max', 12, 2)->nullable();
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('clients');
    }
};
