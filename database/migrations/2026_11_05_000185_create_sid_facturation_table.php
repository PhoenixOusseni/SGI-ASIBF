<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.SID_FACTURATION.
     */
    public function up(): void
    {
        Schema::create('sid_facturation', function (Blueprint $table) {
            $table->id();
            $table->string('ref_mar', 255)->nullable();
            $table->string('abbrev_mar', 255)->nullable();
            $table->string('intitule_mar', 255)->nullable();
            $table->string('lib_chant', 255)->nullable();
            $table->string('annee_mar', 7)->nullable();
            $table->string('code_pays', 16)->nullable();
            $table->decimal('montantht_mar', 20, 0)->nullable();
            $table->decimal('montantht_facture', 20, 0)->nullable();
            $table->decimal('montantht_encaisse', 20, 0)->nullable();
            $table->decimal('taux_execute', 18, 4)->nullable();
            $table->decimal('retenu_garantie', 20, 0)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sid_facturation');
    }
};
