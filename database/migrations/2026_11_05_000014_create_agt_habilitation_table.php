<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.AGT_HABILITATION.
     */
    public function up(): void
    {
        Schema::create('agt_habilitation', function (Blueprint $table) {
            $table->id();
            $table->string('code_hbt', 30)->nullable();
            $table->bigInteger('code')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('agt_habilitation');
    }
};
