<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.SALAIRE_MENSUEL.
     */
    public function up(): void
    {
        Schema::create('salaire_mensuel', function (Blueprint $table) {
            $table->id();
            $table->integer('annee')->nullable();
            $table->string('mois', 50)->nullable();
            $table->bigInteger('cout_mensuel')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('salaire_mensuel');
    }
};
