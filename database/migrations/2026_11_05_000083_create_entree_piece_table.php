<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.ENTREE_PIECE.
     */
    public function up(): void
    {
        Schema::create('entree_piece', function (Blueprint $table) {
            $table->id();
            $table->string('referencepiece', 255)->nullable();
            $table->string('numentree', 255)->nullable();
            $table->decimal('pu_ent', 30, 5)->nullable();
            $table->decimal('qute_ent', 10, 5)->nullable();
            $table->string('observ_ent', 255)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('entree_piece');
    }
};
