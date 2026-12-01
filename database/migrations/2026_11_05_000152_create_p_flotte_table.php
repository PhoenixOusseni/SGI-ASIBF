<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.P_FLOTTE.
     */
    public function up(): void
    {
        Schema::create('p_flotte', function (Blueprint $table) {
            $table->id();
            $table->string('num_flotte', 20)->nullable();
            $table->string('ref_serie', 15)->nullable();
            $table->string('etat_flotte', 15)->nullable();
            $table->string('util_flotte', 15)->nullable()->default('Non Attribué');
            $table->string('utilwha_flotte', 5)->nullable()->default('NON');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('p_flotte');
    }
};
