<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.DETAIL_FICHE_DRS.
     */
    public function up(): void
    {
        Schema::create('detail_fiche_drs', function (Blueprint $table) {
            $table->id();
            $table->string('code_xts', 8)->nullable();
            $table->decimal('stockphy_drs', 18, 4)->nullable();
            $table->decimal('qutederappro_drs', 10, 3)->nullable();
            $table->decimal('qutestock_drs', 10, 3)->nullable();
            $table->decimal('prix', 20, 3)->nullable();
            $table->decimal('quteappro_drs', 20, 3)->nullable();
            $table->dateTime('datederappro_drs')->nullable();
            $table->string('code_drs', 20)->nullable();
            $table->text('design_art')->nullable();
            $table->string('unit_art', 20)->nullable();
            $table->decimal('montant_ligne', 15, 3)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_fiche_drs');
    }
};
