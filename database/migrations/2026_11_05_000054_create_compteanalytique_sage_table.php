<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.COMPTEANALYTIQUE_SAGE.
     */
    public function up(): void
    {
        Schema::create('compteanalytique_sage', function (Blueprint $table) {
            $table->id();
            $table->string('ca_num', 20)->nullable();
            $table->string('nomcanum', 255)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('compteanalytique_sage');
    }
};
