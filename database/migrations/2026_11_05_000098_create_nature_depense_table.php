<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.NATURE_DEPENSE.
     */
    public function up(): void
    {
        Schema::create('nature_depense', function (Blueprint $table) {
            $table->id();
            $table->string('code_nat', 15)->nullable();
            $table->string('libelle_nat', 100)->nullable();
            $table->text('observations')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('nature_depense');
    }
};
