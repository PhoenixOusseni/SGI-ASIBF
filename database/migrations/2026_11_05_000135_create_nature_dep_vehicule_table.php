<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.NATURE_DEP_VEHICULE.
     */
    public function up(): void
    {
        Schema::create('nature_dep_vehicule', function (Blueprint $table) {
            $table->id();
            $table->string('code_nat', 15)->nullable();
            $table->string('num_vehi', 20)->nullable();
            $table->text('observations')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('nature_dep_vehicule');
    }
};
