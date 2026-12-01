<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.HABILITATION.
     */
    public function up(): void
    {
        Schema::create('habilitation', function (Blueprint $table) {
            $table->id();
            $table->string('code_hbt', 30)->nullable();
            $table->string('libelle_hbt', 100)->nullable();
            $table->string('nom_module', 100)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('habilitation');
    }
};
