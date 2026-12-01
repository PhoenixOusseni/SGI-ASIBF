<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.CREDOCS.
     */
    public function up(): void
    {
        Schema::create('credocs', function (Blueprint $table) {
            $table->id();
            $table->decimal('num_credoc', 18, 4)->nullable();
            $table->decimal('montant_credoc', 20, 3)->nullable();
            $table->dateTime('date_draft_lc')->nullable();
            $table->dateTime('date_transmission_draft')->nullable();
            $table->dateTime('date_remise_documentaire')->nullable();
            $table->dateTime('date_paiement_facture')->nullable();
            $table->dateTime('date_limite_expedition')->nullable();
            $table->dateTime('date_limite_paiement_lc')->nullable();
            $table->dateTime('date_validite_lc')->nullable();
            $table->decimal('montant_credit_relais', 20, 3)->nullable();
            $table->dateTime('date_lc')->nullable();
            $table->string('num_lc', 30)->nullable();
            $table->string('banque_emettrice', 30)->nullable();
            $table->text('amendements_lc')->nullable();
            $table->decimal('montant_paye', 20, 3)->nullable();
            $table->string('num_cmd', 30)->nullable();
            $table->decimal('solde_progressif', 20, 3)->nullable();
            $table->string('devise_credocs', 10)->nullable();
            $table->string('intitule_credoc', 100)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('credocs');
    }
};
