<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.GIPD_PIECES.
     */
    public function up(): void
    {
        Schema::create('gipd_pieces', function (Blueprint $table) {
            $table->id();
            $table->string('referencepiece', 255)->nullable();
            $table->string('descriptionpiece', 255)->nullable();
            $table->decimal('qttepiece', 20, 2)->nullable();
            $table->decimal('stockalerte', 20, 2)->nullable();
            $table->decimal('prixpiece', 30, 5)->nullable();
            $table->string('num_cat', 15)->nullable();
            $table->string('unite', 50)->nullable();
            $table->string('imgpiece', 255)->nullable();
            $table->string('code_gis', 255)->nullable();
            $table->string('regularite', 60)->nullable();
            $table->string('serialnum', 255)->nullable();
            $table->string('refpiece', 255)->nullable();
            $table->string('marquepiece', 255)->nullable();
            $table->integer('active')->nullable()->default(1);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gipd_pieces');
    }
};
