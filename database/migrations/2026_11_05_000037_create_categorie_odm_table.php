<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.CATEGORIE_ODM.
     */
    public function up(): void
    {
        Schema::create('categorie_odm', function (Blueprint $table) {
            $table->id();
            $table->string('nom_categorie_odm', 15)->nullable();
            $table->string('tranche', 200)->nullable();
            $table->decimal('frais_mensuels', 18, 4)->nullable();
            $table->decimal('frais_vivres', 18, 4)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('categorie_odm');
    }
};
