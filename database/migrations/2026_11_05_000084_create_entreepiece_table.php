<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.ENTREEPIECE.
     */
    public function up(): void
    {
        Schema::create('entreepiece', function (Blueprint $table) {
            $table->id();
            $table->string('numentree', 255)->nullable();
            $table->dateTime('dateentree')->nullable();
            $table->string('matri_emp', 255)->nullable();
            $table->string('numfournisseur', 255)->nullable();
            $table->string('facture', 255)->nullable();
            $table->string('val_ent', 20)->nullable()->default('NON_VALIDER');
            $table->string('user_ent', 255)->nullable();
            $table->dateTime('date_enreg_ent')->nullable();
            $table->string('user_valid_ent', 20)->nullable();
            $table->dateTime('date_valid_ent')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('entreepiece');
    }
};
