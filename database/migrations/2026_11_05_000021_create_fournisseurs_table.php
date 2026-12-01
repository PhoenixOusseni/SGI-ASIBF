<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.FOURNISSEURS.
     */
    public function up(): void
    {
        Schema::create('fournisseurs', function (Blueprint $table) {
            $table->id();
            $table->string('matri_fsseur', 25)->nullable();
            $table->string('nompren_fsseur', 255)->nullable();
            $table->string('adressefournisseur', 255)->nullable();
            $table->string('paysfournisseur', 255)->nullable();
            $table->string('villefournisseur', 60)->nullable();
            $table->string('telephonefixe', 255)->nullable();
            $table->string('email', 255)->nullable();
            $table->string('etat_fsseur', 50)->nullable();
            $table->string('userinsert', 100)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fournisseurs');
    }
};
