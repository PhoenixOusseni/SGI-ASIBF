<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.PRODUIT_MAGASIN.
     */
    public function up(): void
    {
        Schema::create('produit_magasin', function (Blueprint $table) {
            $table->id();
            $table->string('code_xts', 8)->nullable();
            $table->string('code_mag', 25)->nullable();
            $table->decimal('quantite', 20, 3)->nullable();
            $table->bigInteger('quantite_old')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('produit_magasin');
    }
};
