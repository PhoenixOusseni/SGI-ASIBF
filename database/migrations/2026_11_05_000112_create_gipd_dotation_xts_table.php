<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.GIPD_DOTATION_XTS.
     */
    public function up(): void
    {
        Schema::create('gipd_dotation_xts', function (Blueprint $table) {
            $table->id();
            $table->string('numdotation', 255)->nullable();
            $table->string('referencepiece', 255)->nullable();
            $table->decimal('nbrepiece', 20, 2)->nullable();
            $table->decimal('pu_dot', 30, 5)->nullable();
            $table->string('observation', 255)->nullable();
            $table->decimal('nbpiece_repport', 20, 0)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gipd_dotation_xts');
    }
};
