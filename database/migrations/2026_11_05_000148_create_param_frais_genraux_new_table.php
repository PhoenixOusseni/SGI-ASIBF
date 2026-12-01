<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.PARAM_FRAIS_GENRAUX_NEW.
     */
    public function up(): void
    {
        Schema::create('param_frais_genraux_new', function (Blueprint $table) {
            $table->id();
            $table->string('ref_mar', 20)->nullable();
            $table->string('abbrev_mar', 250)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('param_frais_genraux_new');
    }
};
