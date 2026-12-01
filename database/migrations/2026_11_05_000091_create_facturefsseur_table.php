<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.FACTUREFSSEUR.
     */
    public function up(): void
    {
        Schema::create('facturefsseur', function (Blueprint $table) {
            $table->id();
            $table->string('num_fact', 50)->nullable();
            $table->string('num_decl', 255)->nullable();
            $table->dateTime('date_fact')->nullable();
            $table->string('fsseur', 255)->nullable();
            $table->decimal('montant_fact', 20, 3)->nullable();
            $table->string('numcom_conf', 255)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('facturefsseur');
    }
};
