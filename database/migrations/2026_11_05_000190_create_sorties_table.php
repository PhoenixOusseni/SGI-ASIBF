<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.SORTIES.
     */
    public function up(): void
    {
        Schema::create('sorties', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('num_sort')->nullable();
            $table->dateTime('date_sort')->nullable();
            $table->string('lib_sort', 240)->nullable();
            $table->string('destination', 20)->nullable();
            $table->string('ref_mar', 255)->nullable();
            $table->bigInteger('num_chan')->nullable();
            $table->string('num_ouvrage', 20)->nullable();
            $table->string('num_vehi', 20)->nullable();
            $table->bigInteger('num_site')->nullable();
            $table->bigInteger('code_dest')->nullable();
            $table->string('code_equipe', 20)->nullable();
            $table->string('numbl_sort', 255)->nullable();
            $table->dateTime('date_sort_insert')->nullable();
            $table->dateTime('date_sort_update')->nullable();
            $table->string('user_sort_insert', 25)->nullable();
            $table->string('user_sort_update', 25)->nullable();
            $table->string('type_sort', 2)->nullable();
            $table->string('magasin', 25)->nullable();
            $table->string('validpatron', 1)->nullable();
            $table->string('traitement', 1)->nullable();
            $table->string('init_matri_emp', 25)->nullable();
            $table->string('benef_matri_emp', 25)->nullable();
            $table->string('maj_sort', 1)->nullable();
            $table->bigInteger('index_act')->nullable();
            $table->string('regula', 25)->nullable();
            $table->string('bcnib', 255)->nullable();
            $table->string('percep_matri_emp', 25)->nullable();
            $table->dateTime('dateregul')->nullable();
            $table->string('vregul', 1)->nullable();
            $table->string('accordregul', 1)->nullable();
            $table->string('commentregul', 255)->nullable();
            $table->string('periode_sort', 25)->nullable();
            $table->string('observ_sort', 255)->nullable();
            $table->string('code_feb', 20)->nullable();
            $table->bigInteger('valeur_totale')->nullable();
            $table->string('chef_sect_matri_emp', 25)->nullable();
            $table->dateTime('date_decis_chef_section')->nullable();
            $table->string('contr_matri_emp', 25)->nullable();
            $table->dateTime('date_decis_serv_control')->nullable();
            $table->string('etat_sortie', 15)->nullable()->default('NON_VALIDER');
            $table->string('init_ref_sect', 50)->nullable();
            $table->string('dem_ref_sect', 50)->nullable();
            $table->string('ssection_ref_sect', 50)->nullable();
            $table->string('dem_matri_emp', 25)->nullable();
            $table->string('code_nat', 15)->nullable();
            $table->string('code_trx', 15)->nullable();
            $table->string('user_sort_valid', 25)->nullable();
            $table->dateTime('date_sort_valid')->nullable();
            $table->string('etat_conf_mag', 15)->nullable()->default('NON_CONFIRMER');
            $table->string('etat_conf_dir', 15)->nullable()->default('NON_CONFIRMER');
            $table->dateTime('date_conf_mag')->nullable();
            $table->dateTime('date_conf_dir')->nullable();
            $table->string('user_conf_mag', 25)->nullable();
            $table->string('user_conf_dir', 25)->nullable();
            $table->string('code_centre_interet_ancien', 20)->nullable();
            $table->string('code_centre_regroup', 20)->nullable();
            $table->string('comptabilisen', 10)->nullable()->default('OUI');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sorties');
    }
};
