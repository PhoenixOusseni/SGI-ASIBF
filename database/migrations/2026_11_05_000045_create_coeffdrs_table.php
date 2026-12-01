<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.COEFFDRS.
     */
    public function up(): void
    {
        Schema::create('coeffdrs', function (Blueprint $table) {
            $table->id();
            $table->decimal('an_coeff', 18, 4)->nullable();
            $table->decimal('conso_coeff', 18, 4)->nullable();
            $table->decimal('conson_coeff', 18, 4)->nullable();
            $table->string('referencepiece', 10)->nullable();
            $table->string('numdrs', 255)->nullable();
            $table->decimal('val_coeff', 18, 4)->nullable();
            $table->string('magasinier', 255)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('coeffdrs');
    }
};
