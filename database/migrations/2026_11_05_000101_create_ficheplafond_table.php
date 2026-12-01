<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.FICHEPLAFOND.
     */
    public function up(): void
    {
        Schema::create('ficheplafond', function (Blueprint $table) {
            $table->id();
            $table->decimal('montantplafond', 18, 4)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ficheplafond');
    }
};
