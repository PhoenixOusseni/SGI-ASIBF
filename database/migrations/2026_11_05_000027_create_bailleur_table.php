<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.BAILLEUR.
     */
    public function up(): void
    {
        Schema::create('bailleur', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('code')->nullable();
            $table->string('libelle', 255)->nullable();
            $table->string('sigle_bailleur', 20)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bailleur');
    }
};
