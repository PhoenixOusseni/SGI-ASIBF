<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.CONTRATPRTS.
     */
    public function up(): void
    {
        Schema::create('contratprts', function (Blueprint $table) {
            $table->id();
            $table->string('numcrtprt', 255)->nullable();
            $table->string('ref_mar', 255)->nullable();
            $table->dateTime('datedebcrtprt')->nullable();
            $table->bigInteger('dureecrtprt')->nullable();
            $table->dateTime('datefincrtprt')->nullable();
            $table->string('natprescrtprt', 255)->nullable();
            $table->dateTime('dateruptcrtprt')->nullable();
            $table->bigInteger('montatcrtprt')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contratprts');
    }
};
