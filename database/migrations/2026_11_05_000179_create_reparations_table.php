<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.REPARATIONS.
     */
    public function up(): void
    {
        Schema::create('reparations', function (Blueprint $table) {
            $table->id();
            $table->decimal('num_rep', 18, 4)->nullable();
            $table->decimal('num_vehi', 18, 4)->nullable();
            $table->decimal('num_type_panne', 18, 4)->nullable();
            $table->string('matri_declarant', 30)->nullable();
            $table->dateTime('date_declaration')->nullable();
            $table->dateTime('date_entree_garage')->nullable();
            $table->string('matri_affect_rep', 30)->nullable();
            $table->dateTime('date_sortie')->nullable();
            $table->string('matri_ctrl_garage', 30)->nullable();
            $table->string('matri_ctrl_utilisateur', 30)->nullable();
            $table->string('usertinsert', 30)->nullable();
            $table->string('dateinsert', 30)->nullable();
            $table->string('etat_reparation', 20)->nullable();
            $table->string('description_panne', 255)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reparations');
    }
};
