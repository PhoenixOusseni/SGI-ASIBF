<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.CHANTIERS.
     */
    public function up(): void
    {
        Schema::create('chantiers', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('num_chan')->nullable();
            $table->string('ref_mar', 255)->nullable();
            $table->string('code_chan', 160)->nullable();
            $table->string('lib_chan', 255)->nullable();
            $table->string('lieu_chant', 50)->nullable();
            $table->string('num_cptechant', 13)->nullable();
            $table->bigInteger('niv_exec_chantier')->nullable();
            $table->string('etat_chantier', 50)->nullable();
            $table->decimal('distance_km', 18, 4)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('chantiers');
    }
};
