<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.DETAIL_FICHE_ENG.
     */
    public function up(): void
    {
        Schema::create('detail_fiche_eng', function (Blueprint $table) {
            $table->id();
            $table->string('num_fich', 255)->nullable();
            $table->string('designdet_fich', 150)->nullable();
            $table->string('autreunitdet_fich', 100)->nullable();
            $table->string('unitdet_fich', 100)->nullable();
            $table->decimal('numdet_fich', 18, 4)->nullable();
            $table->decimal('pudet_fich', 20, 4)->nullable();
            $table->decimal('qutedet_fich', 20, 4)->nullable();
            $table->decimal('qutedetcumul_fich', 20, 4)->nullable();
            $table->decimal('montantcumul_fich', 20, 3)->nullable();
            $table->decimal('montantcumultemp', 20, 3)->nullable();
            $table->decimal('pu', 20, 3)->nullable();
            $table->string('code_art', 8)->nullable();
            $table->bigInteger('indexactuel_fich')->nullable();
            $table->bigInteger('indexprecedent_fich')->nullable();
            $table->string('design_comp', 255)->nullable();
            $table->decimal('num_reg_odm', 18, 4)->nullable();
            $table->string('statut', 20)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_fiche_eng');
    }
};
