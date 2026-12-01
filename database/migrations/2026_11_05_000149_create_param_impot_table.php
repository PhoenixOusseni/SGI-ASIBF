<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.PARAM_IMPOT.
     */
    public function up(): void
    {
        Schema::create('param_impot', function (Blueprint $table) {
            $table->id();
            $table->string('id_param', 20)->nullable();
            $table->string('centre_interet', 250)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('param_impot');
    }
};
