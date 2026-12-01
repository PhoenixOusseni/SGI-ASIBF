<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.PRESTATAIRES.
     */
    public function up(): void
    {
        Schema::create('prestataires', function (Blueprint $table) {
            $table->id();
            $table->string('matri_pres', 25)->nullable();
            $table->string('nom_pres', 50)->nullable();
            $table->string('prenom_pres', 150)->nullable();
            $table->string('cnib_pres', 25)->nullable();
            $table->dateTime('datenais_pres')->nullable();
            $table->string('raisonsoc_pres', 255)->nullable();
            $table->string('ifu_pres', 100)->nullable();
            $table->string('regimefisc_pres', 50)->nullable();
            $table->string('type_pres', 25)->nullable();
            $table->string('nivetude_pres', 25)->nullable();
            $table->string('permis_pres', 2)->nullable();
            $table->dateTime('dpermis_pres')->nullable();
            $table->string('nomcontact_pres', 255)->nullable();
            $table->string('telcontact_pres', 255)->nullable();
            $table->integer('effectif_pres')->nullable();
            $table->string('adresse_pres', 255)->nullable();
            $table->string('tel_pres', 50)->nullable();
            $table->string('email_pres', 100)->nullable();
            $table->string('situamarti_pres', 25)->nullable();
            $table->string('adjoint_pres', 100)->nullable();
            $table->string('marchepublic_pres', 4)->nullable();
            $table->dateTime('dateexp_pres')->nullable();
            $table->string('etat_pres', 5)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prestataires');
    }
};
