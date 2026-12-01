<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.CP_MENSUEL.
     */
    public function up(): void
    {
        Schema::create('cp_mensuel', function (Blueprint $table) {
            $table->id();
            $table->integer('annee')->nullable();
            $table->string('mois', 50)->nullable();
            $table->bigInteger('montant')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cp_mensuel');
    }
};
