<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.GIPD_CATEGORIES_XTS.
     */
    public function up(): void
    {
        Schema::create('gipd_categories_xts', function (Blueprint $table) {
            $table->id();
            $table->string('num_cat', 60)->nullable();
            $table->string('num_gcat', 60)->nullable();
            $table->string('libellecategorie', 255)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gipd_categories_xts');
    }
};
