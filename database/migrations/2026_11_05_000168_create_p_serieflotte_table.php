<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.P_SERIEFLOTTE.
     */
    public function up(): void
    {
        Schema::create('p_serieflotte', function (Blueprint $table) {
            $table->id();
            $table->string('ref_serie', 15)->nullable();
            $table->string('lib_serie', 15)->nullable();
            $table->string('pays', 50)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('p_serieflotte');
    }
};
