<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.ORDREMISSIONS.
     */
    public function up(): void
    {
        Schema::create('ordremissions', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('numero_od')->nullable();
            $table->string('ref_od', 50)->nullable();
            $table->string('matrisec_od', 30)->nullable();
            $table->string('matriinit_od', 25)->nullable();
            $table->string('matribene_od', 25)->nullable();
            $table->dateTime('datedep_od')->nullable();
            $table->string('destination_od', 255)->nullable();
            $table->string('duree_od', 255)->nullable();
            $table->string('itineraire_od', 255)->nullable();
            $table->string('transport_od', 255)->nullable();
            $table->dateTime('dateinsert_od')->nullable();
            $table->string('ref_mar', 255)->nullable();
            $table->string('refsect_dem', 255)->nullable();
            $table->string('refsect_ben', 255)->nullable();
            $table->string('refsect_aum', 255)->nullable();
            $table->string('numerochrono_od', 15)->nullable();
            $table->string('motif_mission', 255)->nullable();
            $table->dateTime('date_dep_siege')->nullable();
            $table->dateTime('date_ret_theo')->nullable();
            $table->dateTime('date_ret_reel')->nullable();
            $table->dateTime('date_arr_filiale')->nullable();
            $table->dateTime('date_dep_filiale')->nullable();
            $table->dateTime('date_arr_siege')->nullable();
            $table->string('approsec_dep_siege', 150)->nullable();
            $table->dateTime('dateapprosec_dep_siege')->nullable();
            $table->string('approchef_dep_siege', 150)->nullable();
            $table->dateTime('dateapprochef_dep_siege')->nullable();
            $table->string('approadm_arr_filiale', 150)->nullable();
            $table->dateTime('dateapproadm_arr_filiale')->nullable();
            $table->string('approadm_dep_filiale', 150)->nullable();
            $table->dateTime('dateapproadm_dep_filiale')->nullable();
            $table->dateTime('dateapprochef_arr_filiale')->nullable();
            $table->string('approchef_arr_filiale', 150)->nullable();
            $table->string('approsec_arr_filiale', 150)->nullable();
            $table->dateTime('dateapprosec_arr_filiale')->nullable();
            $table->string('approsec_dep_filiale', 150)->nullable();
            $table->dateTime('dateapprosec_dep_filiale')->nullable();
            $table->string('approsec_arr_siege', 150)->nullable();
            $table->dateTime('dateapprosec_arr_siege')->nullable();
            $table->string('approchef_dep_filiale', 150)->nullable();
            $table->dateTime('dateapprochef_dep_filiale')->nullable();
            $table->string('approchef_arr_siege', 150)->nullable();
            $table->dateTime('dateapprochef_arr_siege')->nullable();
            $table->string('situation_od', 25)->nullable()->default('ACTIF');
            $table->string('etat_od', 25)->nullable()->default('SAISIE');
            $table->string('observ', 255)->nullable();
            $table->string('categorie', 15)->nullable()->default('A');
            $table->dateTime('date_arr_filiale_adm')->nullable();
            $table->dateTime('date_dep_filiale_adm')->nullable();
            $table->dateTime('date_dep_siege_secu')->nullable();
            $table->dateTime('date_arr_filiale_secu')->nullable();
            $table->dateTime('date_dep_filiale_secu')->nullable();
            $table->dateTime('date_arr_siege_secu')->nullable();
            $table->decimal('num_chantier', 18, 4)->nullable();
            $table->decimal('num_site', 18, 4)->nullable();
            $table->string('type_mission', 20)->nullable()->default('EXTERNE');
            $table->dateTime('date_signature_ag')->nullable();
            $table->string('matri_ctrl', 30)->nullable();
            $table->string('matrigrh', 30)->nullable();
            $table->string('date_signature_ctrl', 30)->nullable();
            $table->string('date_signature_grh', 30)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ordremissions');
    }
};
