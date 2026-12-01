<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.FINANCEMENT.
     */
    public function up(): void
    {
        Schema::create('financement', function (Blueprint $table) {
            $table->id();
            $table->string('ref_mar', 255)->nullable();
            $table->bigInteger('code')->nullable();
            $table->decimal('montant', 20, 0)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('financement');
    }
};
