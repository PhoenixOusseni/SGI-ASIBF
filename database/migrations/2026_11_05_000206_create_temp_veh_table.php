<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.TEMP_VEH.
     */
    public function up(): void
    {
        Schema::create('temp_veh', function (Blueprint $table) {
            $table->id();
            $table->string('imma_vehi', 50)->nullable();
            $table->decimal('prix_loc_jour', 18, 4)->nullable();
            $table->decimal('prix_loc_mois', 18, 4)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('temp_veh');
    }
};
