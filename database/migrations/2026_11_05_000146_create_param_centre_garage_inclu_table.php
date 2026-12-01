<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.PARAM_CENTRE_GARAGE_INCLU.
     */
    public function up(): void
    {
        Schema::create('param_centre_garage_inclu', function (Blueprint $table) {
            $table->id();
            $table->string('code_centre_regroup', 20)->nullable();
            $table->string('libelle_centre_regroup', 250)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('param_centre_garage_inclu');
    }
};
