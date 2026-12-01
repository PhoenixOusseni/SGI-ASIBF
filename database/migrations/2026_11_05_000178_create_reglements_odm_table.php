<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.REGLEMENTS_ODM.
     */
    public function up(): void
    {
        Schema::create('reglements_odm', function (Blueprint $table) {
            $table->id();
            $table->decimal('id_reglement', 18, 4)->nullable();
            $table->string('mois', 20)->nullable();
            $table->dateTime('date_debut')->nullable();
            $table->dateTime('date_fin')->nullable();
            $table->string('etat_reglement', 20)->nullable()->default('RAS');
            $table->string('num_fe', 50)->nullable();
            $table->string('numero_odm', 100)->nullable();
            $table->dateTime('date_valid_cpt')->nullable();
            $table->dateTime('date_valid_chef_section')->nullable();
            $table->dateTime('date_valid_chef_sec')->nullable();
            $table->dateTime('date_valid_adm')->nullable();
            $table->dateTime('date_percep')->nullable();
            $table->string('matri_chef_section', 50)->nullable();
            $table->string('matri_chef_sec', 50)->nullable();
            $table->string('matri_adm', 50)->nullable();
            $table->string('afficher', 3)->nullable()->default('NON');
            $table->integer('dernier')->nullable()->default(0);
            $table->integer('num_mois')->nullable()->default(1);
            $table->decimal('nb_jours', 18, 4)->nullable();
            $table->string('matri_compta', 30)->nullable();
            $table->bigInteger('montant')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reglements_odm');
    }
};
