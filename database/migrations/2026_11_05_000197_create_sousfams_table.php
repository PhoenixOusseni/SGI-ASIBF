<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.SOUSFAMS.
     */
    public function up(): void
    {
        Schema::create('sousfams', function (Blueprint $table) {
            $table->id();
            $table->string('code_sfam', 4)->nullable();
            $table->string('code_fam', 3)->nullable();
            $table->string('lib_sfam', 240)->nullable();
            $table->decimal('qute_sfam', 18, 4)->nullable();
            $table->decimal('stock_mini', 18, 4)->nullable();
            $table->string('f_famille', 150)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sousfams');
    }
};
