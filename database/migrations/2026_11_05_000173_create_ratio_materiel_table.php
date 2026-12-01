<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.RATIO_MATERIEL.
     */
    public function up(): void
    {
        Schema::create('ratio_materiel', function (Blueprint $table) {
            $table->id();
            $table->decimal('id_ratio', 20, 0)->nullable();
            $table->integer('annee')->nullable();
            $table->string('mois', 50)->nullable();
            $table->string('ref_marche', 200)->nullable();
            $table->string('abrev_marche', 200)->nullable();
            $table->decimal('valeur_ratio', 15, 4)->nullable();
            $table->bigInteger('valeur_cmp')->nullable();
            $table->bigInteger('valeur_nme')->nullable();
            $table->bigInteger('valeur_cout')->nullable();
            $table->bigInteger('valeur_sum_cmp')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ratio_materiel');
    }
};
