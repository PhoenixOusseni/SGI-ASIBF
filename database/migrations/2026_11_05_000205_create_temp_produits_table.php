<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.TEMP_PRODUITS.
     */
    public function up(): void
    {
        Schema::create('temp_produits', function (Blueprint $table) {
            $table->id();
            $table->string('code_xts', 8)->nullable();
            $table->string('code_sfam', 4)->nullable();
            $table->text('design_xts')->nullable();
            $table->string('unit_xts', 20)->nullable();
            $table->decimal('qute_xts', 20, 3)->nullable();
            $table->dateTime('datereg')->nullable();
            $table->decimal('pu_xts', 20, 4)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('temp_produits');
    }
};
