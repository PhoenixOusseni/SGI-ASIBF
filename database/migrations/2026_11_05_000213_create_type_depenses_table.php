<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.TYPE_DEPENSES.
     */
    public function up(): void
    {
        Schema::create('type_depenses', function (Blueprint $table) {
            $table->id();
            $table->integer('num_type')->nullable();
            $table->string('lib_type', 100)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('type_depenses');
    }
};
