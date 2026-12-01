<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.COUT_MATERIEL.
     */
    public function up(): void
    {
        Schema::create('cout_materiel', function (Blueprint $table) {
            $table->id();
            $table->integer('annee')->nullable();
            $table->bigInteger('ec_sens')->nullable();
            $table->decimal('montant', 38, 0)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cout_materiel');
    }
};
