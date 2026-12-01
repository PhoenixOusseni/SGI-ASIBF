<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.GIPD_ENTREES.
     */
    public function up(): void
    {
        Schema::create('gipd_entrees', function (Blueprint $table) {
            $table->id();
            $table->string('numentree', 255)->nullable();
            $table->dateTime('dateentree')->nullable();
            $table->string('matri_emp', 255)->nullable();
            $table->string('numfournisseur', 255)->nullable();
            $table->string('facture', 255)->nullable();
            $table->decimal('val_ent', 38, 0)->nullable()->default(0);
            $table->string('user_ent', 255)->nullable();
            $table->string('confirmbecpt', 15)->nullable()->default('NON_CONFIRMER');
            $table->string('confirmbemag', 15)->nullable()->default('NON_CONFIRMER');
            $table->string('userconfirbemag', 15)->nullable();
            $table->string('userconfirmbecpt', 15)->nullable();
            $table->dateTime('dateconfirmbemag')->nullable();
            $table->dateTime('dateconfirmbecpt')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gipd_entrees');
    }
};
