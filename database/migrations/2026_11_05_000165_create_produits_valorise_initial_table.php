<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.PRODUITS_VALORISE_INITIAL.
     */
    public function up(): void
    {
        Schema::create('produits_valorise_initial', function (Blueprint $table) {
            $table->id();
            $table->string('code_xts', 8)->nullable();
            $table->decimal('qute_xts', 20, 3)->nullable()->default(0);
            $table->dateTime('fdate')->nullable();
            $table->decimal('cmup_xts', 20, 3)->nullable();
            $table->string('etat_xts', 20)->nullable()->default('JOURS');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('produits_valorise_initial');
    }
};
