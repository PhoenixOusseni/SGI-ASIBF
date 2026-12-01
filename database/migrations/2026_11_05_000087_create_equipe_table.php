<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.EQUIPE.
     */
    public function up(): void
    {
        Schema::create('equipe', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('numero_equip')->nullable();
            $table->string('nom_equip', 255)->nullable();
            $table->string('chef_matri_emp', 25)->nullable();
            $table->string('chefadj_matri_emp', 25)->nullable();
            $table->string('actif', 3)->nullable()->default('OUI');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('equipe');
    }
};
