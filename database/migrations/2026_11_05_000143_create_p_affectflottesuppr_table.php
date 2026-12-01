<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.P_AFFECTFLOTTESUPPR.
     */
    public function up(): void
    {
        Schema::create('p_affectflottesuppr', function (Blueprint $table) {
            $table->id();
            $table->string('ref_utilflotte', 50)->nullable();
            $table->string('num_flotte', 20)->nullable();
            $table->string('moisaffect', 20)->nullable();
            $table->string('observ', 255)->nullable();
            $table->string('majutil', 1)->nullable()->default('0');
            $table->string('supprdot', 1)->nullable();
            $table->dateTime('datesuppr')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('p_affectflottesuppr');
    }
};
