<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.CENTRE_INTERET.
     */
    public function up(): void
    {
        Schema::create('centre_interet', function (Blueprint $table) {
            $table->id();
            $table->string('code_centre_interet', 20)->nullable();
            $table->text('libelle_centre_int')->nullable();
            $table->text('observation')->nullable();
            $table->string('type_centre_int', 50)->nullable();
            $table->string('code_centre_regroup', 20)->nullable();
            $table->string('type_destination', 100)->nullable();
            $table->string('code_centre_regroupii', 20)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('centre_interet');
    }
};
