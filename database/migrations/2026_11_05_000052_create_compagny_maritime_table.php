<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.COMPAGNY_MARITIME.
     */
    public function up(): void
    {
        Schema::create('compagny_maritime', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('code_comp_marit')->nullable();
            $table->string('intitule_compagny', 200)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('compagny_maritime');
    }
};
