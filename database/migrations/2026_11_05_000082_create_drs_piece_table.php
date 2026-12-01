<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.DRS_PIECE.
     */
    public function up(): void
    {
        Schema::create('drs_piece', function (Blueprint $table) {
            $table->id();
            $table->string('numdrs', 25)->nullable();
            $table->string('referencepiece', 25)->nullable();
            $table->decimal('qute_derappro', 10, 5)->nullable();
            $table->dateTime('date_derappro')->nullable();
            $table->decimal('qute_appro', 10, 5)->nullable();
            $table->decimal('vsorttotal', 10, 5)->nullable();
            $table->decimal('diff', 10, 5)->nullable();
            $table->decimal('temps', 10, 5)->nullable();
            $table->decimal('quantitestock', 10, 3)->nullable();
            $table->decimal('prix', 10, 3)->nullable();
            $table->decimal('stockphys', 10, 3)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('drs_piece');
    }
};
