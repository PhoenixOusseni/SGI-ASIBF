<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.PRODUITS_COMMANDES.
     */
    public function up(): void
    {
        Schema::create('produits_commandes', function (Blueprint $table) {
            $table->id();
            $table->string('code_xts', 8)->nullable();
            $table->string('num_cmd', 30)->nullable();
            $table->decimal('quantite_cmd', 15, 3)->nullable();
            $table->decimal('prix_unit', 15, 3)->nullable();
            $table->decimal('montant_prod_cmd', 20, 3)->nullable();
            $table->integer('num_prod_cmd')->nullable();
            $table->string('designation', 255)->nullable();
            $table->string('unite', 20)->nullable();
            $table->decimal('qte_total', 20, 2)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('produits_commandes');
    }
};
