<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.PROD.
     */
    public function up(): void
    {
        Schema::create('prod', function (Blueprint $table) {
            $table->id();
            $table->string('code', 100)->nullable();
            $table->string('designation', 255)->nullable();
            $table->string('unite', 100)->nullable();
            $table->decimal('qute', 18, 4)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prod');
    }
};
