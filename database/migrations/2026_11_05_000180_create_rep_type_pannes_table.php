<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.REP_TYPE_PANNES.
     */
    public function up(): void
    {
        Schema::create('rep_type_pannes', function (Blueprint $table) {
            $table->bigInteger('id')->primary();
            $table->string('lib_type_panne', 150)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rep_type_pannes');
    }
};
