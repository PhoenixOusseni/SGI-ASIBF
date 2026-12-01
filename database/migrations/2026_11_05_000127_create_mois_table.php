<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.MOIS.
     */
    public function up(): void
    {
        Schema::create('mois', function (Blueprint $table) {
            $table->id();
            $table->integer('code_mois')->nullable();
            $table->string('libelle_mois', 25)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mois');
    }
};
