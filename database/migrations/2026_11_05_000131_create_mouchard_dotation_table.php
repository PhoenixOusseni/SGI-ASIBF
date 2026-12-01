<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.MOUCHARD_DOTATION.
     */
    public function up(): void
    {
        Schema::create('mouchard_dotation', function (Blueprint $table) {
            $table->id();
            $table->string('numdotation', 255)->nullable();
            $table->string('user_enreg_dot', 255)->nullable();
            $table->dateTime('date_enreg_dot')->nullable();
            $table->string('user_valid_dot', 255)->nullable();
            $table->dateTime('date_valid_dot')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mouchard_dotation');
    }
};
