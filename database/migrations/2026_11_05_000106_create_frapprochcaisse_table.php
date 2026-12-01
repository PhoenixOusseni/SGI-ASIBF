<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.FRAPPROCHCAISSE.
     */
    public function up(): void
    {
        Schema::create('frapprochcaisse', function (Blueprint $table) {
            $table->id();
            $table->decimal('retourtotal', 22, 3)->nullable();
            $table->decimal('liquidtotal', 22, 3)->nullable();
            $table->decimal('justifnliquidtotal', 22, 3)->nullable();
            $table->decimal('njustiftotal', 22, 3)->nullable();
            $table->decimal('rembtotal', 22, 3)->nullable();
            $table->decimal('soldeprec', 22, 3)->nullable();
            $table->decimal('totalrecperiode', 22, 3)->nullable();
            $table->decimal('totalrecgnle', 22, 3)->nullable();
            $table->decimal('totaldecfe', 22, 3)->nullable();
            $table->decimal('totaldec_b', 22, 3)->nullable();
            $table->decimal('solderapp', 22, 3)->nullable();
            $table->decimal('mcheque', 22, 3)->nullable();
            $table->decimal('etc', 22, 3)->nullable();
            $table->decimal('erc', 22, 3)->nullable();
            $table->decimal('rcc', 22, 3)->nullable();
            $table->decimal('re', 22, 3)->nullable();
            $table->decimal('observ', 22, 3)->nullable();
            $table->decimal('surplus', 22, 3)->nullable();
            $table->decimal('manquant', 22, 3)->nullable();
            $table->decimal('njustifanttotal', 22, 3)->nullable();
            $table->decimal('scumul', 22, 3)->nullable();
            $table->decimal('justifnliquidanttotal', 22, 3)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('frapprochcaisse');
    }
};
