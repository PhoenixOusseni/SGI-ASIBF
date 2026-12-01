<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.M_ORDREMISSIONS.
     */
    public function up(): void
    {
        Schema::create('m_ordremissions', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('numero_od')->nullable();
            $table->string('matriaum_od', 25)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('m_ordremissions');
    }
};
