<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.ENTREES.
     */
    public function up(): void
    {
        Schema::create('entrees', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('num_ent')->nullable();
            $table->string('matri_fsseur', 25)->nullable();
            $table->dateTime('date_ent')->nullable();
            $table->string('lib_ent', 240)->nullable();
            $table->string('ref_ent', 240)->nullable();
            $table->string('numbl_ent', 255)->nullable();
            $table->dateTime('date_ent_insert')->nullable();
            $table->dateTime('date_ent_update')->nullable();
            $table->string('user_ent_insert', 25)->nullable();
            $table->string('user_ent_update', 25)->nullable();
            $table->string('type_ent', 2)->nullable()->default('E');
            $table->string('magasin', 25)->nullable();
            $table->string('maj_ent', 1)->nullable()->default('0');
            $table->string('vehicule', 255)->nullable();
            $table->string('valextract', 1)->nullable()->default('0');
            $table->decimal('codefamille', 18, 4)->nullable();
            $table->dateTime('datevalidation')->nullable();
            $table->string('f_famille', 150)->nullable();
            $table->string('regula', 25)->nullable();
            $table->string('bcnib', 255)->nullable();
            $table->string('bfsseur', 255)->nullable();
            $table->string('nomprenperso_ent', 255)->nullable();
            $table->string('identitefsseur', 255)->nullable();
            $table->string('genre_ent', 15)->nullable();
            $table->string('code_dest', 255)->nullable();
            $table->string('user_ent_validation', 255)->nullable();
            $table->string('vregul', 1)->nullable();
            $table->dateTime('dateregul')->nullable();
            $table->string('accordregul', 1)->nullable()->default('0');
            $table->string('etat_entree', 20)->nullable();
            $table->string('ach_matri_emp', 25)->nullable();
            $table->string('dot_matri_emp', 25)->nullable();
            $table->bigInteger('num_chan')->nullable();
            $table->bigInteger('valeur_totale')->nullable();
            $table->string('etat_conf_ent_mag', 15)->nullable()->default('NON_CONFIRMER');
            $table->dateTime('date_conf_ent_mag')->nullable();
            $table->string('user_conf_ent_mag', 25)->nullable();
            $table->string('etat_conf_ent_cpt', 15)->nullable()->default('NON_CONFIRMER');
            $table->dateTime('date_conf_ent_cpt')->nullable();
            $table->string('user_conf_ent_cpt', 25)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('entrees');
    }
};
