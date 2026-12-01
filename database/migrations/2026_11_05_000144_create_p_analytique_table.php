<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.P_ANALYTIQUE.
     */
    public function up(): void
    {
        Schema::create('p_analytique', function (Blueprint $table) {
            $table->id();
            $table->string('a_intitule', 35)->nullable();
            $table->string('a_rupture01a_nom', 21)->nullable();
            $table->decimal('a_rupture01a_lg', 38, 0)->nullable();
            $table->decimal('a_rupture01a_type', 38, 0)->nullable();
            $table->string('a_rupture02a_nom', 21)->nullable();
            $table->decimal('a_rupture02a_lg', 38, 0)->nullable();
            $table->decimal('a_rupture02a_type', 38, 0)->nullable();
            $table->string('a_rupture03a_nom', 21)->nullable();
            $table->decimal('a_rupture03a_lg', 38, 0)->nullable();
            $table->decimal('a_rupture03a_type', 38, 0)->nullable();
            $table->string('a_rupture04a_nom', 21)->nullable();
            $table->decimal('a_rupture04a_lg', 38, 0)->nullable();
            $table->decimal('a_rupture04a_type', 38, 0)->nullable();
            $table->string('a_rupture05a_nom', 21)->nullable();
            $table->decimal('a_rupture05a_lg', 38, 0)->nullable();
            $table->decimal('a_rupture05a_type', 38, 0)->nullable();
            $table->string('a_rupture06a_nom', 21)->nullable();
            $table->decimal('a_rupture06a_lg', 38, 0)->nullable();
            $table->decimal('a_rupture06a_type', 38, 0)->nullable();
            $table->string('ca_num', 13)->nullable();
            $table->decimal('a_colonne', 38, 0)->nullable();
            $table->decimal('a_imputation', 38, 0)->nullable();
            $table->decimal('a_obligatoire', 38, 0)->nullable();
            $table->decimal('cbindice', 38, 0)->nullable();
            $table->decimal('cbmarq', 38, 0)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('p_analytique');
    }
};
