<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.COMPTEANALYTIQUEGLOBAL_SAGE.
     */
    public function up(): void
    {
        Schema::create('compteanalytiqueglobal_sage', function (Blueprint $table) {
            $table->id();
            $table->string('ca_num', 20)->nullable();
            $table->decimal('montant', 20, 3)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('compteanalytiqueglobal_sage');
    }
};
