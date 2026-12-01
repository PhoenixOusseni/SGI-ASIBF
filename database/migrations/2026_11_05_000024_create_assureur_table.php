<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.ASSUREUR.
     */
    public function up(): void
    {
        Schema::create('assureur', function (Blueprint $table) {
            $table->id();
            $table->string('code', 10)->nullable();
            $table->string('nom_assureur', 200)->nullable();
            $table->string('sigle_assueur', 20)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('assureur');
    }
};
