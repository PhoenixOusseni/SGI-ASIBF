<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.AVENANT.
     */
    public function up(): void
    {
        Schema::create('avenant', function (Blueprint $table) {
            $table->id();
            $table->string('num_avena', 120)->nullable();
            $table->string('ref_mar', 255)->nullable();
            $table->string('objet_avena', 255)->nullable();
            $table->decimal('mont_av_ht', 20, 0)->nullable();
            $table->integer('delaiexe_avena')->nullable();
            $table->dateTime('datefin_avena')->nullable();
            $table->decimal('montant_av_ttc', 20, 0)->nullable();
            $table->string('cautbonexec', 3)->nullable();
            $table->decimal('tauxbonexec', 10, 3)->nullable();
            $table->string('cautavandem', 3)->nullable();
            $table->decimal('tauxavandem', 10, 3)->nullable();
            $table->dateTime('datedeb_avena')->nullable();
            $table->string('valdelai', 4)->nullable();
            $table->decimal('montantbase_ht', 20, 0)->nullable();
            $table->decimal('montantbase_ttc', 20, 0)->nullable();
            $table->bigInteger('delaibase')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('avenant');
    }
};
