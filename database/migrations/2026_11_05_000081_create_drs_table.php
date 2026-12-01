<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.DRS.
     */
    public function up(): void
    {
        Schema::create('drs', function (Blueprint $table) {
            $table->id();
            $table->string('numdrs', 25)->nullable();
            $table->dateTime('date_drs')->nullable();
            $table->string('magasinier', 255)->nullable();
            $table->string('matri_emp', 25)->nullable();
            $table->string('situation', 25)->nullable();
            $table->string('etat', 25)->nullable();
            $table->string('destination', 255)->nullable();
            $table->decimal('andebut_drs', 18, 4)->nullable();
            $table->decimal('anfin_drs', 18, 4)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('drs');
    }
};
