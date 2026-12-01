<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.CENTRE_INTERET_REGROUPII.
     */
    public function up(): void
    {
        Schema::create('centre_interet_regroupii', function (Blueprint $table) {
            $table->id();
            $table->string('code_centre_regroupii', 20)->nullable();
            $table->text('libelle_centre_regroupii')->nullable();
            $table->text('observation')->nullable();
            $table->string('type_centre_int', 50)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('centre_interet_regroupii');
    }
};
