<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.SECTIONS.
     */
    public function up(): void
    {
        Schema::create('sections', function (Blueprint $table) {
            $table->id();
            $table->string('ref_sect', 50)->nullable();
            $table->string('lib_sect', 200)->nullable();
            $table->integer('numid_sect')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sections');
    }
};
