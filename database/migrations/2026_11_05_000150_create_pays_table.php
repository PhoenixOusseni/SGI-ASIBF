<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.PAYS.
     */
    public function up(): void
    {
        Schema::create('pays', function (Blueprint $table) {
            $table->id();
            $table->string('code_pays', 16)->nullable();
            $table->string('nom_pays', 60)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pays');
    }
};
