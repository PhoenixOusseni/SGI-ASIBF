<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.VEHICULESTEST.
     */
    public function up(): void
    {
        Schema::create('vehiculestest', function (Blueprint $table) {
            $table->id();
            $table->string('imma_vehi', 30)->nullable();
            $table->decimal('prix_loc_jour', 20, 5)->nullable();
            $table->decimal('prix_loc_mois', 20, 5)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vehiculestest');
    }
};
