<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.MAJCENTRE.
     */
    public function up(): void
    {
        Schema::create('majcentre', function (Blueprint $table) {
            $table->id();
            $table->string('anccode', 20)->nullable();
            $table->string('libelleanciencode', 255)->nullable();
            $table->string('newcode', 20)->nullable();
            $table->string('libellenewcode', 255)->nullable();
            $table->string('numerood', 20)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('majcentre');
    }
};
