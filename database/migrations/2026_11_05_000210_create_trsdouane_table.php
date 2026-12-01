<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.TRSDOUANE.
     */
    public function up(): void
    {
        Schema::create('trsdouane', function (Blueprint $table) {
            $table->id();
            $table->string('num_trs', 20)->nullable();
            $table->string('imma_trs', 20)->nullable();
            $table->string('design_trs', 100)->nullable();
            $table->string('type_trs', 15)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('trsdouane');
    }
};
