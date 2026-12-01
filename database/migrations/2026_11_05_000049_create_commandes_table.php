<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.COMMANDES.
     */
    public function up(): void
    {
        Schema::create('commandes', function (Blueprint $table) {
            $table->id();
            $table->string('num_cmd', 30)->nullable();
            $table->string('conditions_paiement', 255)->nullable();
            $table->dateTime('date_etablissement_bc')->nullable();
            $table->string('incoterms', 100)->nullable();
            $table->decimal('montant_cmd', 20, 3)->nullable();
            $table->dateTime('delai_paiement')->nullable();
            $table->string('devise', 15)->nullable();
            $table->dateTime('date_debut_projet')->nullable();
            $table->dateTime('date_fin_projet')->nullable();
            $table->string('num_cotation', 50)->nullable();
            $table->string('devise_cmd', 10)->nullable();
            $table->string('type_commande', 50)->nullable();
            $table->decimal('montant_avance', 20, 3)->nullable();
            $table->string('mode_reglement', 30)->nullable();
            $table->dateTime('date_arc')->nullable();
            $table->string('type_document', 25)->nullable()->default('PROFORMA');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('commandes');
    }
};
