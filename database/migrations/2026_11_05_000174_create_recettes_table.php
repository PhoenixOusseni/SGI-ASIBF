<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.RECETTES.
     */
    public function up(): void
    {
        Schema::create('recettes', function (Blueprint $table) {
            $table->id();
            $table->decimal('num_recette', 18, 4)->nullable();
            $table->string('nom_prenom', 150)->nullable();
            $table->integer('annee')->nullable();
            $table->string('nature', 10)->nullable();
            $table->string('banque', 20)->nullable();
            $table->string('numero_cheque', 20)->nullable();
            $table->string('date_insert', 30)->nullable();
            $table->string('user_insert', 20)->nullable();
            $table->string('telephone', 30)->nullable();
            $table->string('matri_emp', 30)->nullable();
            $table->string('motif', 255)->nullable();
            $table->decimal('montant', 18, 4)->nullable();
            $table->string('date_modif', 30)->nullable();
            $table->string('user_modif', 30)->nullable();
            $table->string('etat_recette', 20)->nullable()->default('NON_VALIDE');
            $table->string('date_valid', 30)->nullable();
            $table->string('user_valid', 30)->nullable();
            $table->string('num_pc', 20)->nullable()->default('000');
            $table->string('pays', 20)->nullable()->default('Burkina Faso');
            $table->string('num_cnib', 30)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('recettes');
    }
};
