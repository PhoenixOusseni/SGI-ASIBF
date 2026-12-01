<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.TYPE_ASSURANCES.
     */
    public function up(): void
    {
        Schema::create('type_assurances', function (Blueprint $table) {
            $table->id();
            $table->decimal('num_type', 18, 4)->nullable();
            $table->string('libelle', 50)->nullable();
            $table->string('description', 200)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('type_assurances');
    }
};
