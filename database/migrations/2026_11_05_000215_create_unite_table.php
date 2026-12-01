<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.UNITE.
     */
    public function up(): void
    {
        Schema::create('unite', function (Blueprint $table) {
            $table->id();
            $table->string('code', 10)->nullable();
            $table->string('libelle', 100)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('unite');
    }
};
