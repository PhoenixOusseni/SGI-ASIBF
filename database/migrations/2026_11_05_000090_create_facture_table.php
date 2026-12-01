<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.FACTURE.
     */
    public function up(): void
    {
        Schema::create('facture', function (Blueprint $table) {
            $table->id();
            $table->string('num_ordre', 12)->nullable();
            $table->string('ref_mar', 255)->nullable();
            $table->string('num_facture', 255)->nullable();
            $table->dateTime('date_facture')->nullable();
            $table->decimal('montantf_htva', 20, 0)->nullable();
            $table->decimal('montantf_ttc', 20, 0)->nullable();
            $table->string('num_decompte', 20)->nullable();
            $table->string('type_pieces', 255)->nullable();
            $table->string('ref_pieces', 255)->nullable();
            $table->string('observations', 255)->nullable();
            $table->string('type_facture', 100)->nullable();
            $table->decimal('retenue', 20, 0)->nullable();
            $table->decimal('mt_tva', 20, 0)->nullable();
            $table->dateTime('date_reglement')->nullable();
            $table->dateTime('datedepot_facture')->nullable();
            $table->decimal('montantfr_htva', 20, 0)->nullable();
            $table->decimal('montantf_ht', 20, 0)->nullable();
            $table->decimal('montantfr_ht', 20, 0)->nullable();
            $table->decimal('montantfr_ttc', 20, 0)->nullable();
            $table->decimal('montantfr_payer', 20, 0)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('facture');
    }
};
