<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.FOURNISSEUR.
     */
    public function up(): void
    {
        Schema::create('fournisseur', function (Blueprint $table) {
            $table->id();
            $table->string('numfournisseur', 255)->nullable();
            $table->string('nomfournisseur', 255)->nullable();
            $table->string('adressefournisseur', 255)->nullable();
            $table->string('paysfurnisseur', 255)->nullable();
            $table->string('villefournisseur', 255)->nullable();
            $table->string('telephonefixe', 255)->nullable();
            $table->string('telephonefax', 255)->nullable();
            $table->string('email', 255)->nullable();
            $table->string('siteweb', 255)->nullable();
            $table->string('matri_sgi', 20)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fournisseur');
    }
};
