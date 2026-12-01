<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.TYPE_OUVRAGE.
     */
    public function up(): void
    {
        Schema::create('type_ouvrage', function (Blueprint $table) {
            $table->id();
            $table->string('code_type', 20)->nullable();
            $table->string('lib_ouvrage', 255)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('type_ouvrage');
    }
};
