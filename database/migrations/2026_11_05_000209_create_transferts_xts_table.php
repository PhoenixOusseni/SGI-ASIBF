<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.TRANSFERTS_XTS.
     */
    public function up(): void
    {
        Schema::create('transferts_xts', function (Blueprint $table) {
            $table->id();
            $table->integer('num_transf')->nullable();
            $table->string('code_xts', 8)->nullable();
            $table->text('design_xts')->nullable();
            $table->string('observation', 255)->nullable();
            $table->decimal('qte_transf', 20, 3)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transferts_xts');
    }
};
