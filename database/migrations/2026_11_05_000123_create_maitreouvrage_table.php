<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.MAITREOUVRAGE.
     */
    public function up(): void
    {
        Schema::create('maitreouvrage', function (Blueprint $table) {
            $table->id();
            $table->string('code_mou', 16)->nullable();
            $table->string('nom_mou', 255)->nullable();
            $table->string('adr_mou', 255)->nullable();
            $table->string('tel_mou', 20)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('maitreouvrage');
    }
};
