<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.GARAGE.
     */
    public function up(): void
    {
        Schema::create('garage', function (Blueprint $table) {
            $table->id();
            $table->string('code', 50)->nullable();
            $table->string('libelle', 200)->nullable();
            $table->string('sigle', 50)->nullable();
            $table->string('nom_responsable', 100)->nullable();
            $table->string('contact', 100)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('garage');
    }
};
