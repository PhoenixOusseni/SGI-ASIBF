<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.COMDRS_PRODUIT.
     */
    public function up(): void
    {
        Schema::create('comdrs_produit', function (Blueprint $table) {
            $table->id();
            $table->string('numcom_drs', 150)->nullable();
            $table->string('code_xts', 8)->nullable();
            $table->decimal('stockphy_drs', 18, 4)->nullable();
            $table->decimal('qutederappro_drs', 10, 3)->nullable();
            $table->decimal('qutestock_drs', 10, 3)->nullable();
            $table->decimal('prix', 20, 3)->nullable();
            $table->decimal('quteappro_drs', 20, 3)->nullable();
            $table->dateTime('datederappro_drs')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('comdrs_produit');
    }
};
