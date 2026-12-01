<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.SSOUS_CENTRE_INTERET.
     */
    public function up(): void
    {
        Schema::create('ssous_centre_interet', function (Blueprint $table) {
            $table->id();
            $table->string('code_sscentre_interet', 20)->nullable();
            $table->text('libelle_centre_int')->nullable();
            $table->text('observation')->nullable();
            $table->string('code_scentre_interet', 20)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ssous_centre_interet');
    }
};
