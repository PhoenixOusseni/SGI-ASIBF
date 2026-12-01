<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.REGLEMENT_FACTURE.
     */
    public function up(): void
    {
        Schema::create('reglement_facture', function (Blueprint $table) {
            $table->id();
            $table->string('num_reglement', 12)->nullable();
            $table->string('num_ordre', 12)->nullable();
            $table->string('num_facture', 255)->nullable();
            $table->dateTime('date_facture')->nullable();
            $table->dateTime('date_reglement')->nullable();
            $table->string('mode_reglement', 255)->nullable();
            $table->string('ref_reglement', 255)->nullable();
            $table->decimal('montantreg_ht', 20, 0)->nullable();
            $table->decimal('montantreg_ttc', 20, 0)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reglement_facture');
    }
};
