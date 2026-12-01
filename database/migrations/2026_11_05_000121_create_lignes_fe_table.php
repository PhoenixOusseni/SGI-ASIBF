<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.LIGNES_FE.
     */
    public function up(): void
    {
        Schema::create('lignes_fe', function (Blueprint $table) {
            $table->id();
            $table->decimal('num_ligne', 18, 4)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lignes_fe');
    }
};
