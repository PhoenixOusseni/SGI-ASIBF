<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.BESOINS.
     */
    public function up(): void
    {
        Schema::create('besoins', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('num_bes')->nullable();
            $table->dateTime('date_bes')->nullable();
            $table->string('num_fact', 255)->nullable();
            $table->string('marketeur', 255)->nullable();
            $table->string('affect_bes', 255)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('besoins');
    }
};
