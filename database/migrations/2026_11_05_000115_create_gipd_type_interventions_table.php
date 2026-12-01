<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.GIPD_TYPE_INTERVENTIONS.
     */
    public function up(): void
    {
        Schema::create('gipd_type_interventions', function (Blueprint $table) {
            $table->id();
            $table->string('num_type_inter', 50)->nullable();
            $table->string('libelle_type', 100)->nullable();
            $table->string('description_type', 255)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gipd_type_interventions');
    }
};
