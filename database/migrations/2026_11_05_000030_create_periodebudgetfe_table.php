<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.PERIODEBUDGETFE.
     */
    public function up(): void
    {
        Schema::create('periodebudgetfe', function (Blueprint $table) {
            $table->id();
            $table->string('codeperi_bdg', 50)->nullable();
            $table->dateTime('datedebut_bdg')->nullable();
            $table->dateTime('datefin_bdg')->nullable();
            $table->string('userinsert_bdg', 25)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('periodebudgetfe');
    }
};
