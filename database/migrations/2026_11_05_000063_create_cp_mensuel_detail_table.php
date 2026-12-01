<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.CP_MENSUEL_DETAIL.
     */
    public function up(): void
    {
        Schema::create('cp_mensuel_detail', function (Blueprint $table) {
            $table->id();
            $table->integer('annee')->nullable();
            $table->integer('mois')->nullable();
            $table->bigInteger('montant')->nullable();
            $table->string('intitule', 255)->nullable();
            $table->string('numerocheque', 50)->nullable();
            $table->string('banque', 50)->nullable();
            $table->dateTime('dateop')->nullable();
            $table->decimal('numeroecriture', 18, 4)->nullable();
            $table->string('baseappli', 50)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cp_mensuel_detail');
    }
};
