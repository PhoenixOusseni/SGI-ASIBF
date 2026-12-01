<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.MOUCHARD_ENTREE.
     */
    public function up(): void
    {
        Schema::create('mouchard_entree', function (Blueprint $table) {
            $table->id();
            $table->string('numentree', 255)->nullable();
            $table->string('user_enreg_ent', 255)->nullable();
            $table->dateTime('date_enreg_ent')->nullable();
            $table->string('user_valid_ent', 255)->nullable();
            $table->dateTime('date_valid_ent')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mouchard_entree');
    }
};
