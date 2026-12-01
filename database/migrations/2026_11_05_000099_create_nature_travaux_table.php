<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.NATURE_TRAVAUX.
     */
    public function up(): void
    {
        Schema::create('nature_travaux', function (Blueprint $table) {
            $table->id();
            $table->string('code_trx', 15)->nullable();
            $table->string('libelle_trx', 100)->nullable();
            $table->text('observations')->nullable();
            $table->string('code_centre_interet', 15)->nullable()->default('3');
            $table->string('code_trx_regroup', 20)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('nature_travaux');
    }
};
