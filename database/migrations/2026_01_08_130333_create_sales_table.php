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
        Schema::create('Sales', function (Blueprint $table) {
            $table->id('id_sale');
            
            $table->foreignId('id_property')->nullable();
            $table->foreignId('id_client')->nullable();
            $table->foreignId('id_employee')->nullable();
            
            $table->decimal('final_price', 12, 2);
            $table->decimal('commission', 10, 2)->nullable();
            
            // sale_date avec valeur par défaut (aujourd'hui, 8 janvier 2026)
            $table->date('sale_date')->useCurrent(); 
            
            $table->decimal('notary_fees', 10, 2)->nullable();

            $table->foreign('id_property')->references('id_property')->on('Properties');
            $table->foreign('id_client')->references('id_client')->on('Clients');
            $table->foreign('id_employee')->references('id_employee')->on('Employees');
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sales');
    }
};
