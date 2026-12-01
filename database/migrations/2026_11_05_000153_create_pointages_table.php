<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.POINTAGES.
     */
    public function up(): void
    {
        Schema::create('pointages', function (Blueprint $table) {
            $table->id();
            $table->string('num_pointage', 20)->nullable();
            $table->string('num_jour', 25)->nullable();
            $table->bigInteger('salaire')->nullable();
            $table->string('periode1', 15)->nullable();
            $table->string('periode2', 15)->nullable();
            $table->string('periode3', 15)->nullable();
            $table->string('periode4', 15)->nullable();
            $table->string('periode5', 15)->nullable();
            $table->string('periode6', 15)->nullable();
            $table->string('periode7', 15)->nullable();
            $table->string('periode8', 15)->nullable();
            $table->string('periode9', 15)->nullable();
            $table->string('periode10', 15)->nullable();
            $table->string('periode11', 15)->nullable();
            $table->string('periode12', 15)->nullable();
            $table->string('periode13', 15)->nullable();
            $table->string('periode14', 15)->nullable();
            $table->string('periode15', 15)->nullable();
            $table->string('periode16', 15)->nullable();
            $table->string('concat', 100)->nullable();
            $table->bigInteger('retenu')->nullable();
            $table->bigInteger('netapayer')->nullable();
            $table->string('mois', 10)->nullable();
            $table->string('an', 10)->nullable();
            $table->string('pericompt', 2)->nullable();
            $table->bigInteger('nb_jour')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pointages');
    }
};
