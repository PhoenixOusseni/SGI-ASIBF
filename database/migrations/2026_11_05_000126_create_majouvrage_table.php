<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.MAJOUVRAGE.
     */
    public function up(): void
    {
        Schema::create('majouvrage', function (Blueprint $table) {
            $table->id();
            $table->string('numouanc', 25)->nullable();
            $table->string('numounew', 25)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('majouvrage');
    }
};
