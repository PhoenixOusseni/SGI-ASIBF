<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.COTATIONS.
     */
    public function up(): void
    {
        Schema::create('cotations', function (Blueprint $table) {
            $table->id();
            $table->string('num_cotation', 50)->nullable();
            $table->dateTime('date_demande_cotation')->nullable();
            $table->dateTime('date_valid_cotation')->nullable();
            $table->decimal('montant_global', 20, 3)->nullable();
            $table->string('matri_fsseur', 25)->nullable();
            $table->string('ref_mar', 255)->nullable();
            $table->string('etat_cotation', 15)->nullable()->default('NON_VALIDER');
            $table->string('devise_cotation', 10)->nullable();
            $table->dateTime('date_cotation')->nullable();
            $table->string('ref_cotation', 50)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cotations');
    }
};
