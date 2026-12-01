<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.RAPPORTFE.
     */
    public function up(): void
    {
        Schema::create('rapportfe', function (Blueprint $table) {
            $table->id();
            $table->string('num_rap', 255)->nullable();
            $table->dateTime('date_rap')->nullable();
            $table->string('num_fiche', 255)->nullable();
            $table->string('initiateur_rap', 255)->nullable();
            $table->dateTime('datedep_rap')->nullable();
            $table->dateTime('datefin_rap')->nullable();
            $table->decimal('heuredep_rap', 18, 4)->nullable();
            $table->decimal('heurefin_rap', 18, 4)->nullable();
            $table->string('user_rap', 50)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rapportfe');
    }
};
