<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.TEMP_GIPD.
     */
    public function up(): void
    {
        Schema::create('temp_gipd', function (Blueprint $table) {
            $table->id();
            $table->string('matri_gipd', 50)->nullable();
            $table->string('matri_sgi', 50)->nullable();
            $table->string('nompren_emp', 255)->nullable();
            $table->string('profession', 150)->nullable();
            $table->string('source', 20)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('temp_gipd');
    }
};
