<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.OUVRAGE.
     */
    public function up(): void
    {
        Schema::create('ouvrage', function (Blueprint $table) {
            $table->id();
            $table->string('num_ouvrage', 20)->nullable();
            $table->string('code_type', 20)->nullable();
            $table->string('numsite', 50)->nullable();
            $table->string('nom_ouvrage', 255)->nullable();
            $table->bigInteger('delais_ouvrage')->nullable();
            $table->dateTime('date_debtrx')->nullable();
            $table->dateTime('date_finprev')->nullable();
            $table->dateTime('date_finefect')->nullable();
            $table->string('valdelai_ouvrage', 5)->nullable();
            $table->string('etat_ouvrage', 50)->nullable();
            $table->bigInteger('niv_exec_ouvrage')->nullable();
            $table->text('obs_ouvrage')->nullable();
            $table->string('type_ouvrage', 20)->nullable();
            $table->string('num_cpteouv', 13)->nullable();
            $table->string('code_centre_interet', 20)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ouvrage');
    }
};
