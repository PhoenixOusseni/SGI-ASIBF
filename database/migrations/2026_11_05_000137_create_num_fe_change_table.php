<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.NUM_FE_CHANGE.
     */
    public function up(): void
    {
        Schema::create('num_fe_change', function (Blueprint $table) {
            $table->id();
            $table->string('num_fich', 10)->nullable();
            $table->string('new_num_fiche', 10)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('num_fe_change');
    }
};
