<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.PROD_SERVICE.
     */
    public function up(): void
    {
        Schema::create('prod_service', function (Blueprint $table) {
            $table->id();
            $table->string('code', 10)->nullable();
            $table->string('libelle', 150)->nullable();
            $table->string('unite', 20)->nullable();
            $table->string('type', 10)->nullable();
            $table->string('code_centre_interet', 100)->nullable();
            $table->decimal('num_mois_odm', 18, 4)->nullable();
            $table->decimal('etapes_douane', 18, 4)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prod_service');
    }
};
