<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.DEPENSES.
     */
    public function up(): void
    {
        Schema::create('depenses', function (Blueprint $table) {
            $table->id();
            $table->decimal('num_depense', 18, 4)->nullable();
            $table->dateTime('date_depense')->nullable();
            $table->dateTime('date_limite_reglement')->nullable();
            $table->decimal('montant_depense', 20, 3)->nullable();
            $table->integer('num_type')->nullable();
            $table->string('num_expd', 30)->nullable();
            $table->string('intitule_depense', 255)->nullable();
            $table->string('num_facture', 50)->nullable();
            $table->string('nom_percepteur', 100)->nullable();
            $table->string('reference_depense', 50)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('depenses');
    }
};
