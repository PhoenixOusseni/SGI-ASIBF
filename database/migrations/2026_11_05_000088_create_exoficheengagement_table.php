<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.EXOFICHEENGAGEMENT.
     */
    public function up(): void
    {
        Schema::create('exoficheengagement', function (Blueprint $table) {
            $table->id();
            $table->string('an_exo', 10)->nullable();
            $table->string('etat_exo', 10)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('exoficheengagement');
    }
};
