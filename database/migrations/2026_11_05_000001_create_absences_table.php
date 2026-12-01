<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.ABSENCES.
     */
    public function up(): void
    {
        Schema::create('absences', function (Blueprint $table) {
            $table->id();
            $table->decimal('id_absence', 18, 4)->nullable();
            $table->dateTime('created_at')->nullable();
            $table->dateTime('updated_at')->nullable();
            $table->decimal('nb_jours', 3, 1)->nullable();
            $table->string('matri_dem', 30)->nullable();
            $table->decimal('id_type_absence', 18, 4)->nullable();
            $table->decimal('id_motif_absence', 18, 4)->nullable();
            $table->dateTime('date_debut')->nullable();
            $table->dateTime('date_fin')->nullable();
            $table->string('moment_journee', 20)->nullable();
            $table->integer('hors_bf')->nullable();
            $table->integer('contact_domicile')->nullable();
            $table->integer('no_contact')->nullable();
            $table->string('numero_contact', 30)->nullable();
            $table->string('matri_chef_section', 30)->nullable();
            $table->dateTime('date_appro_chef')->nullable();
            $table->integer('num_mois')->nullable();
            $table->string('etat_absence', 20)->nullable();
            $table->string('sect_dem', 30)->nullable();
            $table->integer('avis_chef')->nullable();
            $table->string('ville', 100)->nullable()->default('Ouagadougou');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('absences');
    }
};
