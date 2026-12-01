<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.AGT_HABILITATION_FAMILLE.
     */
    public function up(): void
    {
        Schema::create('agt_habilitation_famille', function (Blueprint $table) {
            $table->id();
            $table->string('codeuser', 150)->nullable();
            $table->string('codefamille', 255)->nullable();
            $table->string('couleur', 15)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('agt_habilitation_famille');
    }
};
