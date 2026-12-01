<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.NUMERO.
     */
    public function up(): void
    {
        Schema::create('numero', function (Blueprint $table) {
            $table->id();
            $table->string('matri_four', 20)->nullable();
            $table->string('numfournisseur', 20)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('numero');
    }
};
