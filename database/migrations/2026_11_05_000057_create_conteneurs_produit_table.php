<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.CONTENEURS_PRODUIT.
     */
    public function up(): void
    {
        Schema::create('conteneurs_produit', function (Blueprint $table) {
            $table->id();
            $table->decimal('num_conteneur', 38, 0)->nullable();
            $table->string('code_xts', 8)->nullable();
            $table->decimal('quantite_livre', 15, 3)->nullable();
            $table->string('designation', 255)->nullable();
            $table->string('unite', 20)->nullable();
            $table->decimal('code_cont_prod', 20, 0)->nullable();
            $table->decimal('valeur_ml', 20, 0)->nullable();
            $table->bigInteger('nbre_joint')->nullable();
            $table->bigInteger('nbre_pate')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('conteneurs_produit');
    }
};
