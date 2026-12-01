<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.GRANDECATEGORIE.
     */
    public function up(): void
    {
        Schema::create('grandecategorie', function (Blueprint $table) {
            $table->id();
            $table->string('num_gcat', 60)->nullable();
            $table->text('glibelle')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('grandecategorie');
    }
};
