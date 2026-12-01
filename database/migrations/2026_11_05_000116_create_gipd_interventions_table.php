<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.GIPD_INTERVENTIONS.
     */
    public function up(): void
    {
        Schema::create('gipd_interventions', function (Blueprint $table) {
            $table->id();
            $table->string('num_inter', 50)->nullable();
            $table->string('num_vehi', 50)->nullable();
            $table->string('description_panne', 255)->nullable();
            $table->dateTime('date_declaration')->nullable();
            $table->string('matri_declarant', 25)->nullable();
            $table->dateTime('date_debut_inter')->nullable();
            $table->dateTime('date_fin_inter')->nullable();
            $table->string('matri_ctrl_sortie', 25)->nullable();
            $table->string('matri_mecanicien', 25)->nullable();
            $table->string('matri_userinsert', 25)->nullable();
            $table->dateTime('dateinsert')->nullable()->useCurrent();
            $table->string('num_type_inter', 50)->nullable();
            $table->string('statut_intervention', 50)->nullable()->default('SAISIE');
            $table->string('priorite_intervention', 50)->nullable();
            $table->string('observation', 255)->nullable();
            $table->decimal('index_actuel_veh', 18, 4)->nullable();
            $table->string('constat_garage', 255)->nullable();
            $table->string('taches_effectues', 255)->nullable();
            $table->decimal('montant_prestation', 18, 4)->nullable();
            $table->decimal('montant_pieces', 18, 4)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gipd_interventions');
    }
};
