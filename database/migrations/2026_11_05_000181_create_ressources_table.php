<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.RESSOURCES.
     */
    public function up(): void
    {
        Schema::create('ressources', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('num_res')->nullable();
            $table->string('nom_res', 50)->nullable();
            $table->string('type_res', 150)->nullable();
            $table->string('genre_res', 150)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ressources');
    }
};
