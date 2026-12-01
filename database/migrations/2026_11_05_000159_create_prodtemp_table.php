<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.PRODTEMP.
     */
    public function up(): void
    {
        Schema::create('prodtemp', function (Blueprint $table) {
            $table->id();
            $table->string('item', 10)->nullable();
            $table->decimal('numdas', 18, 4)->nullable();
            $table->dateTime('datedas')->nullable();
            $table->string('periodedas', 10)->nullable();
            $table->decimal('andas', 18, 4)->nullable();
            $table->decimal('moisdas', 18, 4)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prodtemp');
    }
};
