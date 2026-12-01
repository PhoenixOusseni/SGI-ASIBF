<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.DPI_MARCHE.
     */
    public function up(): void
    {
        Schema::create('dpi_marche', function (Blueprint $table) {
            $table->id();
            $table->string('num_dpi', 100)->nullable();
            $table->string('ref_mar', 255)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dpi_marche');
    }
};
