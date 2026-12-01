<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.AFFECT_DISPOS.
     */
    public function up(): void
    {
        Schema::create('affect_dispos', function (Blueprint $table) {
            $table->id();
            $table->string('num_dispo', 20)->nullable();
            $table->string('matri_emp', 30)->nullable();
            $table->dateTime('date_debut')->nullable();
            $table->dateTime('date_fin')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('affect_dispos');
    }
};
