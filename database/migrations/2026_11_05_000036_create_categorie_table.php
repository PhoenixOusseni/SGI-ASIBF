<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.CATEGORIE.
     */
    public function up(): void
    {
        Schema::create('categorie', function (Blueprint $table) {
            $table->id();
            $table->string('libellecategorie', 255)->nullable();
            $table->string('num_gcat', 60)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('categorie');
    }
};
