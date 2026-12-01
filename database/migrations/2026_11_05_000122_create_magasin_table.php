<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.MAGASIN.
     */
    public function up(): void
    {
        Schema::create('magasin', function (Blueprint $table) {
            $table->id();
            $table->string('code_mag', 25)->nullable();
            $table->string('libelle_mag', 255)->nullable();
            $table->string('emplacement_mag', 50)->nullable();
            $table->string('nom_pren_resp_mag', 100)->nullable();
            $table->string('contact_resp_mag', 20)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('magasin');
    }
};
