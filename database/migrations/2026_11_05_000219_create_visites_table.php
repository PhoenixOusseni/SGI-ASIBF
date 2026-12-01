<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.VISITES.
     */
    public function up(): void
    {
        Schema::create('visites', function (Blueprint $table) {
            $table->id();
            $table->decimal('num_vis', 20, 0)->nullable();
            $table->string('num_vehi', 20)->nullable();
            $table->dateTime('date_vis')->nullable();
            $table->bigInteger('frais_vis')->nullable();
            $table->string('anomalie', 255)->nullable();
            $table->bigInteger('kilomdeb')->nullable();
            $table->bigInteger('kilomfin')->nullable();
            $table->dateTime('datep_vis')->nullable();
            $table->string('situa_vis', 1)->nullable()->default('0');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('visites');
    }
};
