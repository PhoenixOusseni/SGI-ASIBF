<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.PRODUITSDOUANE.
     */
    public function up(): void
    {
        Schema::create('produitsdouane', function (Blueprint $table) {
            $table->id();
            $table->string('code_xts', 6)->nullable();
            $table->text('design_xts')->nullable();
            $table->string('unit_xts', 20)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('produitsdouane');
    }
};
