<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.DECLARATIONDOUANE.
     */
    public function up(): void
    {
        Schema::create('declarationdouane', function (Blueprint $table) {
            $table->id();
            $table->string('num_decl', 255)->nullable();
            $table->string('num_dpi', 100)->nullable();
            $table->dateTime('date_decl')->nullable();
            $table->decimal('montant_decl', 20, 3)->nullable();
            $table->string('numfacttrc_decl', 255)->nullable();
            $table->string('bateautrc_decl', 255)->nullable();
            $table->string('contenairtrc_decl', 100)->nullable();
            $table->string('poidstrc_decl', 50)->nullable();
            $table->string('volumetrc_decl', 50)->nullable();
            $table->dateTime('datetrc_decl')->nullable();
            $table->string('colisagetrc_decl', 255)->nullable();
            $table->string('infocotec_decl', 255)->nullable();
            $table->string('numblremdoc_decl', 100)->nullable();
            $table->decimal('montantremdoc_decl', 20, 3)->nullable();
            $table->string('numfactsect_decl', 100)->nullable();
            $table->dateTime('datefactsect_decl')->nullable();
            $table->string('numtireexo_decl', 100)->nullable();
            $table->dateTime('datetitreexo_decl')->nullable();
            $table->dateTime('dateattfisc_decl')->nullable();
            $table->string('numquittdef_decl', 100)->nullable();
            $table->dateTime('datequittdef_decl')->nullable();
            $table->decimal('montantquittdef_decl', 20, 3)->nullable();
            $table->string('type_decl', 10)->nullable();
            $table->decimal('montantfacttrc_decl', 20, 3)->nullable();
            $table->string('refattfisc_decl', 50)->nullable();
            $table->string('beneattfisc_decl', 150)->nullable();
            $table->string('transitairetrc_decl', 150)->nullable();
            $table->dateTime('datecotec_decl')->nullable();
            $table->string('fsseurcotec_decl', 100)->nullable();
            $table->decimal('montantcotec_decl', 20, 3)->nullable();
            $table->string('poidscotec_decl', 10)->nullable();
            $table->string('volumecotec_decl', 10)->nullable();
            $table->string('numfacttrc_decl1', 255)->nullable();
            $table->dateTime('datetrc_decl1')->nullable();
            $table->decimal('montantfacttrc_decl1', 20, 3)->nullable();
            $table->string('transitairetrc_decl1', 255)->nullable();
            $table->string('numifu_decl', 150)->nullable();
            $table->decimal('montantcaf_decl', 18, 4)->nullable();
            $table->decimal('droitdouane_decl', 18, 4)->nullable();
            $table->string('numdempaie_decl', 150)->nullable();
            $table->string('numbulliquid_decl', 150)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('declarationdouane');
    }
};
