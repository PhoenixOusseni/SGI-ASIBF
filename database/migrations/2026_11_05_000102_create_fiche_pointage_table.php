<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.FICHE_POINTAGE.
     */
    public function up(): void
    {
        Schema::create('fiche_pointage', function (Blueprint $table) {
            $table->id();
            $table->string('num_pointage', 20)->nullable();
            $table->string('num_per', 12)->nullable();
            $table->bigInteger('numeq')->nullable();
            $table->string('libelle_pointage', 160)->nullable();
            $table->dateTime('date_fiche')->nullable();
            $table->char('obser_fiche', 250)->nullable();
            $table->bigInteger('valeur_total')->nullable();
            $table->dateTime('date_sort_insert')->nullable();
            $table->string('user_sort_insert', 30)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fiche_pointage');
    }
};
