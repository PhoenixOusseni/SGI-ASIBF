<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.PERIODE.
     */
    public function up(): void
    {
        Schema::create('periode', function (Blueprint $table) {
            $table->id();
            $table->string('num_per', 12)->nullable();
            $table->dateTime('date_dper')->nullable();
            $table->dateTime('date_fper')->nullable();
            $table->decimal('duree_per', 38, 0)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('periode');
    }
};
