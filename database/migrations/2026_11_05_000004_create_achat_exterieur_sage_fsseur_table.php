<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.ACHAT_EXTERIEUR_SAGE_FSSEUR.
     */
    public function up(): void
    {
        Schema::create('achat_exterieur_sage_fsseur', function (Blueprint $table) {
            $table->id();
            $table->string('ca_num', 20)->nullable();
            $table->decimal('montant', 18, 4)->nullable();
            $table->string('fcomptable', 255)->nullable();
            $table->string('ct_num', 50)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('achat_exterieur_sage_fsseur');
    }
};
