<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.GROUPEVEHI.
     */
    public function up(): void
    {
        Schema::create('groupevehi', function (Blueprint $table) {
            $table->id();
            $table->string('ref_grp', 3)->nullable();
            $table->decimal('interva1', 5, 2)->nullable();
            $table->decimal('interva2', 5, 2)->nullable();
            $table->decimal('intervb1', 5, 2)->nullable();
            $table->decimal('intervb2', 5, 2)->nullable();
            $table->integer('tauxtol')->nullable()->default(15);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('groupevehi');
    }
};
