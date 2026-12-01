<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.VALRRECUP.
     */
    public function up(): void
    {
        Schema::create('valrrecup', function (Blueprint $table) {
            $table->id();
            $table->string('code_centre_interet', 20)->nullable();
            $table->string('type_centre_int', 50)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('valrrecup');
    }
};
