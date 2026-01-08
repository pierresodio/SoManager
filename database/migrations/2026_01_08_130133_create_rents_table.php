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
        Schema::create('Rents', function (Blueprint $table) {
    $table->id('id_rent');

        // Syntaxe foreignId : elle crée automatiquement le bon type (BigInt)
        $table->foreignId('id_property')->constrained('Properties', 'id_property');
        $table->foreignId('id_client')->constrained('Clients', 'id_client');
        $table->foreignId('id_employee')->constrained('Employees', 'id_employee');

        $table->date('start_date');
        $table->date('end_date')->nullable();
        $table->decimal('rent_amount', 10, 2);
        $table->decimal('caution', 10, 2)->nullable();
        $table->string('statut_bail', 50)->nullable();
        });


    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rents');
    }
};
