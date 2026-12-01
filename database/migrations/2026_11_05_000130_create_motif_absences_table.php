<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.MOTIF_ABSENCES.
     */
    public function up(): void
    {
        Schema::create('motif_absences', function (Blueprint $table) {
            $table->id();
            $table->decimal('id_motif', 18, 4)->nullable();
            $table->string('lib_motif', 200)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('motif_absences');
    }
};
