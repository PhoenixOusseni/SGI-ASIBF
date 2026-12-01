<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.SSECTIONS_AFFECTATION.
     */
    public function up(): void
    {
        Schema::create('ssections_affectation', function (Blueprint $table) {
            $table->id();
            $table->string('matri_emp', 25)->nullable();
            $table->string('ref_soussect', 50)->nullable();
            $table->dateTime('dated_affect_ss')->nullable();
            $table->dateTime('datef_affect_ss')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ssections_affectation');
    }
};
