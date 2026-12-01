<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.JOURNALIER.
     */
    public function up(): void
    {
        Schema::create('journalier', function (Blueprint $table) {
            $table->id();
            $table->string('num_jour', 25)->nullable();
            $table->string('nom_jour', 255)->nullable();
            $table->string('prenom_jour', 255)->nullable();
            $table->string('profession_jour', 255)->nullable();
            $table->string('cnib_jour', 255)->nullable();
            $table->char('tel_jour', 30)->nullable();
            $table->string('dispo_emp', 1)->nullable()->default('1');
            $table->string('num_cpteemp', 13)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('journalier');
    }
};
