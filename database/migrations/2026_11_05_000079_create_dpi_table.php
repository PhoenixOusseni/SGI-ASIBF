<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.DPI.
     */
    public function up(): void
    {
        Schema::create('dpi', function (Blueprint $table) {
            $table->id();
            $table->string('num_dpi', 100)->nullable();
            $table->dateTime('date_dpi')->nullable();
            $table->decimal('montant_dpi', 20, 3)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dpi');
    }
};
