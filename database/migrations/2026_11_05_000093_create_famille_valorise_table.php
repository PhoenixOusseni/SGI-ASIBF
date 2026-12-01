<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.FAMILLE_VALORISE.
     */
    public function up(): void
    {
        Schema::create('famille_valorise', function (Blueprint $table) {
            $table->id();
            $table->string('f_famille', 100)->nullable();
            $table->decimal('f_valeur', 20, 3)->nullable();
            $table->dateTime('f_date')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('famille_valorise');
    }
};
