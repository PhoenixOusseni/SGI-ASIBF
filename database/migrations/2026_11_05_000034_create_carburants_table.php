<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.CARBURANTS.
     */
    public function up(): void
    {
        Schema::create('carburants', function (Blueprint $table) {
            $table->id();
            $table->string('lib_car', 10)->nullable();
            $table->integer('prix_litre')->nullable();
            $table->decimal('qute_stock', 10, 3)->nullable()->default(0);
            $table->string('codep', 10)->nullable();
            $table->string('code_pays', 20)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('carburants');
    }
};
