<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.RAPPORT_DAS.
     */
    public function up(): void
    {
        Schema::create('rapport_das', function (Blueprint $table) {
            $table->id();
            $table->string('num_rap_das', 50)->nullable();
            $table->decimal('num_sort', 18, 4)->nullable();
            $table->dateTime('date_sort')->nullable();
            $table->string('user_sort_insert', 25)->nullable();
            $table->string('user_conf_mag', 25)->nullable();
            $table->string('user_conf_dir', 25)->nullable();
            $table->dateTime('date_conf_mag')->nullable();
            $table->dateTime('date_conf_dir')->nullable();
            $table->string('user_sort_valid', 25)->nullable();
            $table->dateTime('date_sort_valid')->nullable();
            $table->decimal('valeur_totale', 15, 3)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rapport_das');
    }
};
