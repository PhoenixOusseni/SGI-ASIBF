<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.ASSURANCE_MARCHE.
     */
    public function up(): void
    {
        Schema::create('assurance_marche', function (Blueprint $table) {
            $table->id();
            $table->string('num_police', 10)->nullable();
            $table->string('code_assureur', 10)->nullable();
            $table->dateTime('date_debut_assur')->nullable();
            $table->dateTime('date_fin_assur')->nullable();
            $table->string('ref_mar', 255)->nullable();
            $table->decimal('montant_assur_mar', 20, 0)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('assurance_marche');
    }
};
