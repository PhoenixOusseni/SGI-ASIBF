<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.CLASSES.
     */
    public function up(): void
    {
        Schema::create('classes', function (Blueprint $table) {
            $table->id();
            $table->string('code_clas', 2)->nullable();
            $table->string('lib_clas', 240)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('classes');
    }
};
