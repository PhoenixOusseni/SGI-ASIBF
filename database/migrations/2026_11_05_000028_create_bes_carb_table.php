<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.BES_CARB.
     */
    public function up(): void
    {
        Schema::create('bes_carb', function (Blueprint $table) {
            $table->id();
            $table->string('lib_car', 10)->nullable();
            $table->bigInteger('qute_bes')->nullable();
            $table->bigInteger('prix_bes')->nullable();
            $table->bigInteger('num_bes')->nullable();
            $table->string('etamaj', 1)->nullable()->default('0');
            $table->string('etamaj1', 1)->nullable()->default('0');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bes_carb');
    }
};
