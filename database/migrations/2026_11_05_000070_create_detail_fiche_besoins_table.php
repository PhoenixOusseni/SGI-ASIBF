<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.DETAIL_FICHE_BESOINS.
     */
    public function up(): void
    {
        Schema::create('detail_fiche_besoins', function (Blueprint $table) {
            $table->id();
            $table->string('code_fiche', 20)->nullable();
            $table->string('code_art', 8)->nullable();
            $table->text('design_art')->nullable();
            $table->string('unit_art', 20)->nullable();
            $table->decimal('qute_demande', 20, 3)->nullable();
            $table->decimal('qute_stock', 20, 3)->nullable();
            $table->decimal('total_ligne', 20, 3)->nullable();
            $table->decimal('mt_consomme', 20, 3)->nullable();
            $table->decimal('pu_art', 20, 3)->nullable();
            $table->string('nouv_prod', 3)->nullable()->default('NON');
            $table->string('transformer', 3)->nullable()->default('NON');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_fiche_besoins');
    }
};
