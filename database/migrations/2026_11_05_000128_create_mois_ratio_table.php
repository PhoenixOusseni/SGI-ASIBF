<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.MOIS_RATIO.
     */
    public function up(): void
    {
        Schema::create('mois_ratio', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('numero')->nullable();
            $table->integer('annee')->nullable();
            $table->string('mois', 2)->nullable();
            $table->dateTime('date_ratio')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mois_ratio');
    }
};
