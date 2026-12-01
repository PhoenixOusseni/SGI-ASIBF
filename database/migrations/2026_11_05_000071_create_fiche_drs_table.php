<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.FICHE_DRS.
     */
    public function up(): void
    {
        Schema::create('fiche_drs', function (Blueprint $table) {
            $table->id();
            $table->string('code_drs', 20)->nullable();
            $table->string('init_ref_sect', 50)->nullable();
            $table->string('init_matri_emp', 25)->nullable();
            $table->string('dem_ref_sect', 50)->nullable();
            $table->string('dem_matri_emp', 25)->nullable();
            $table->string('destination', 20)->nullable();
            $table->string('etat_fiche', 20)->nullable();
            $table->bigInteger('valeur_totale')->nullable();
            $table->string('exec_matri_emp', 25)->nullable();
            $table->string('dir_matri_emp', 25)->nullable();
            $table->string('mag_matri_emp', 25)->nullable();
            $table->string('tech_matri_emp', 25)->nullable();
            $table->string('contr_matri_emp', 25)->nullable();
            $table->string('chef_sect_matri_emp', 25)->nullable();
            $table->string('livr_matri_emp', 25)->nullable();
            $table->string('perc_matri_emp', 25)->nullable();
            $table->dateTime('date_fiche_drs')->nullable();
            $table->string('ref_mar', 255)->nullable();
            $table->bigInteger('num_chan')->nullable();
            $table->string('num_ouvrage', 20)->nullable();
            $table->string('num_vehi', 20)->nullable();
            $table->bigInteger('num_site')->nullable();
            $table->dateTime('date_decis_chef_section')->nullable();
            $table->dateTime('date_decis_serv_control')->nullable();
            $table->string('ssection_ref_sect', 50)->nullable();
            $table->string('benef_matri_emp', 25)->nullable();
            $table->bigInteger('code_dest')->nullable();
            $table->text('observation')->nullable();
            $table->string('code_mag', 25)->nullable();
            $table->string('code_fiche_feb', 20)->nullable();
            $table->string('code_trx', 50)->nullable();
            $table->string('code_equipe', 50)->nullable();
            $table->string('code_nat', 50)->nullable();
            $table->string('type_commande', 100)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fiche_drs');
    }
};
