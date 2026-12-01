<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.FAMILLES.
     */
    public function up(): void
    {
        Schema::create('familles', function (Blueprint $table) {
            $table->id();
            $table->string('code_fam', 3)->nullable();
            $table->string('code_clas', 2)->nullable();
            $table->string('lib_fam', 240)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('familles');
    }
};
