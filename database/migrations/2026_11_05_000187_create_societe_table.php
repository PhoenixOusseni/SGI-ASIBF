<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.SOCIETE.
     */
    public function up(): void
    {
        Schema::create('societe', function (Blueprint $table) {
            $table->id();
            $table->string('code_soc', 10)->nullable();
            $table->string('libelle_soc', 200)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('societe');
    }
};
