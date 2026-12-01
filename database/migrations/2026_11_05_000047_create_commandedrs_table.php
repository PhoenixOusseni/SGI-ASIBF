<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.COMMANDEDRS.
     */
    public function up(): void
    {
        Schema::create('commandedrs', function (Blueprint $table) {
            $table->id();
            $table->string('numcom_drs', 150)->nullable();
            $table->string('matri_emp', 25)->nullable();
            $table->dateTime('datecom_drs')->nullable();
            $table->string('initiateur_drs', 255)->nullable();
            $table->string('detination_drs', 255)->nullable();
            $table->string('provenance', 255)->nullable();
            $table->string('affectation_drs', 255)->nullable();
            $table->string('valid_drs', 11)->nullable();
            $table->string('etat_drs', 15)->nullable();
            $table->string('demandeur_drs', 255)->nullable();
            $table->decimal('andebut_drs', 18, 4)->nullable();
            $table->decimal('anfin_drs', 18, 4)->nullable();
            $table->string('lieucom_drs', 255)->nullable();
            $table->string('obscom_drs', 255)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('commandedrs');
    }
};
