<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.DISPOSITIONS.
     */
    public function up(): void
    {
        Schema::create('dispositions', function (Blueprint $table) {
            $table->id();
            $table->string('num_dispo', 20)->nullable();
            $table->string('num_vehi', 20)->nullable();
            $table->string('numero_od', 20)->nullable();
            $table->decimal('num_chan', 18, 4)->nullable()->default(448);
            $table->dateTime('date_depart_siege')->nullable();
            $table->dateTime('date_arrivee_site')->nullable();
            $table->dateTime('date_depart_site')->nullable();
            $table->dateTime('date_retour_siege')->nullable();
            $table->string('matri_emp', 20)->nullable();
            $table->decimal('temps_mis', 18, 4)->nullable();
            $table->string('montant_total', 20)->nullable();
            $table->string('etat_omd', 20)->nullable()->default('EN COURS');
            $table->string('ref_mar', 20)->nullable();
            $table->string('dateinsert', 30)->nullable();
            $table->string('userinsert', 30)->nullable();
            $table->string('code_pays', 5)->nullable();
            $table->dateTime('date_ret_theo')->nullable();
            $table->decimal('distance', 18, 4)->nullable();
            $table->decimal('montant_jour', 18, 4)->nullable();
            $table->decimal('duree_sejour', 18, 4)->nullable();
            $table->decimal('cout_km', 18, 4)->nullable();
            $table->string('etat_vehi', 20)->nullable();
            $table->dateTime('date_modif')->nullable();
            $table->string('user_modif', 20)->nullable();
            $table->dateTime('date_signature_ag')->nullable();
            $table->string('description', 255)->nullable();
            $table->dateTime('date_cloture')->nullable();
            $table->string('user_cloture', 30)->nullable();
            $table->decimal('montant_mois', 18, 4)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dispositions');
    }
};
