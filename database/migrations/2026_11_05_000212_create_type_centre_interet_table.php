<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.TYPE_CENTRE_INTERET.
     */
    public function up(): void
    {
        Schema::create('type_centre_interet', function (Blueprint $table) {
            $table->id();
            $table->string('code_type', 15)->nullable();
            $table->string('libelle_type_ci', 255)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('type_centre_interet');
    }
};
