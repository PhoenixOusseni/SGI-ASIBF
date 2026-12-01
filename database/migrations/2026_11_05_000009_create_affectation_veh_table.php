<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.AFFECTATION_VEH.
     */
    public function up(): void
    {
        Schema::create('affectation_veh', function (Blueprint $table) {
            $table->id();
            $table->string('matri_emp', 25)->nullable();
            $table->string('num_vehi', 20)->nullable();
            $table->dateTime('date_affect_vehid')->nullable();
            $table->dateTime('date_affect_vehif')->nullable();
            $table->dateTime('dateinsert')->nullable();
            $table->string('userinsert', 20)->nullable();
            $table->string('usermodif', 20)->nullable();
            $table->dateTime('date_modif')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('affectation_veh');
    }
};
