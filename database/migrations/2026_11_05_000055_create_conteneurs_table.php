<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.CONTENEURS.
     */
    public function up(): void
    {
        Schema::create('conteneurs', function (Blueprint $table) {
            $table->id();
            $table->decimal('num_conteneur', 18, 4)->nullable();
            $table->string('ref_conteneur', 50)->nullable();
            $table->string('immat_conteneur', 30)->nullable();
            $table->string('immat_camion', 30)->nullable();
            $table->string('immat_porte_char', 30)->nullable();
            $table->string('nom_chauffeur', 150)->nullable();
            $table->string('num_expd', 30)->nullable();
            $table->string('type_tc', 50)->nullable();
            $table->dateTime('date_depart_ctn_charge_port')->nullable();
            $table->dateTime('date_arrivee_ctn_vide_port')->nullable();
            $table->decimal('poids', 20, 3)->nullable();
            $table->decimal('montant_surestari', 20, 3)->nullable();
            $table->string('num_declaration_douane', 50)->nullable();
            $table->dateTime('date_obtention_exo')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('conteneurs');
    }
};
