<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.DOTATION_PIECE.
     */
    public function up(): void
    {
        Schema::create('dotation_piece', function (Blueprint $table) {
            $table->id();
            $table->string('numdotation', 255)->nullable();
            $table->string('referencepiece', 255)->nullable();
            $table->decimal('nbrepiece', 20, 2)->nullable();
            $table->decimal('pu_dot', 30, 5)->nullable();
            $table->string('observation', 255)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dotation_piece');
    }
};
