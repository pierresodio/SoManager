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
        Schema::create('Properties', function (Blueprint $table) {
            // 1. La clé primaire de la table Properties
            $table->id('id_property'); 

            // 2. La clé étrangère vers Owners (UNE SEULE FOIS)
            // foreignId crée la colonne ET la contrainte proprement
            $table->foreignId('id_owner')
                ->nullable()
                ->constrained('Owners', 'id_owner')
                ->onDelete('set null');

            // 3. Les autres colonnes
            $table->string('titl_property', 200);
            $table->string('type_property', 50);
            $table->float('surface')->nullable();
            $table->integer('number_rooms')->nullable();
            $table->integer('number_salon')->nullable();
            $table->integer('number_bathroom')->nullable();
            $table->integer('number_kitchen')->nullable();
            $table->decimal('price_demande', 12, 2);
            $table->string('city', 100)->nullable();
            $table->text('adresse')->nullable();
            $table->boolean('available')->default(true);
            $table->date('addind_date')->nullable();
        });


    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('properties');
    }
};
