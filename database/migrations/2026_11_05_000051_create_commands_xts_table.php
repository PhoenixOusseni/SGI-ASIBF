<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.COMMANDS_XTS.
     */
    public function up(): void
    {
        Schema::create('commands_xts', function (Blueprint $table) {
            $table->id();
            $table->decimal('num_cmd', 18, 4)->nullable();
            $table->string('code_xts', 20)->nullable();
            $table->string('units_xts', 10)->nullable();
            $table->decimal('pu_xts', 18, 4)->nullable();
            $table->decimal('qute_xts', 18, 4)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('commands_xts');
    }
};
