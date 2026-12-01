<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.CUMUL_COMPTE_ANALITIQUE.
     */
    public function up(): void
    {
        Schema::create('cumul_compte_analitique', function (Blueprint $table) {
            $table->id();
            $table->string('ca_num', 20)->nullable();
            $table->decimal('montant', 18, 4)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cumul_compte_analitique');
    }
};
