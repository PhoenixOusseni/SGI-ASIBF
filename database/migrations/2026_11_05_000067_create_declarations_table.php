<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.DECLARATIONS.
     */
    public function up(): void
    {
        Schema::create('declarations', function (Blueprint $table) {
            $table->id();
            $table->string('ref_decl', 100)->nullable();
            $table->string('num_decl', 255)->nullable();
            $table->string('ref_mar', 255)->nullable();
            $table->string('regime_decl', 10)->nullable();
            $table->string('colisage_decl', 255)->nullable();
            $table->string('nomfsseur_decl', 150)->nullable();
            $table->decimal('valfob_decl', 20, 3)->nullable();
            $table->bigInteger('nbrecolis_decl')->nullable();
            $table->bigInteger('poids_decl')->nullable();
            $table->bigInteger('volume_decl')->nullable();
            $table->dateTime('date_decl')->nullable();
            $table->string('numdpi_decl', 255)->nullable();
            $table->string('numfact_decl', 100)->nullable();
            $table->string('numref_decl', 255)->nullable();
            $table->string('numimma_decl', 255)->nullable();
            $table->string('naturemse_decl', 255)->nullable();
            $table->decimal('numimma2_decl', 18, 4)->nullable();
            $table->decimal('numimma3_decl', 18, 4)->nullable();
            $table->decimal('nbretc40', 18, 4)->nullable();
            $table->decimal('nbretc20', 18, 4)->nullable();
            $table->string('nomnavire', 15)->nullable();
            $table->dateTime('datearrivnavire')->nullable();
            $table->dateTime('datearrivcamion')->nullable();
            $table->string('chauffeurcamion', 15)->nullable();
            $table->string('numimma22_decl', 15)->nullable();
            $table->string('numimma33_decl', 10)->nullable();
            $table->string('num_sommier', 50)->nullable();
            $table->dateTime('dateinsert')->nullable()->useCurrent();
            $table->string('userinsert', 30)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('declarations');
    }
};
