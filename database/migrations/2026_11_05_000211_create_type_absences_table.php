<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.TYPE_ABSENCES.
     */
    public function up(): void
    {
        Schema::create('type_absences', function (Blueprint $table) {
            $table->id();
            $table->decimal('id_type', 18, 4)->nullable();
            $table->string('lib_type', 20)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('type_absences');
    }
};
