<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.DOTATION_X.
     */
    public function up(): void
    {
        Schema::create('dotation_x', function (Blueprint $table) {
            $table->id();
            $table->string('numdotation', 255)->nullable();
            $table->dateTime('datedotation')->nullable();
            $table->string('imma_vehi', 20)->nullable();
            $table->string('matri_emp', 25)->nullable();
            $table->decimal('val_dot', 38, 0)->nullable()->default(0);
            $table->string('user_dot', 255)->nullable();
            $table->string('regularisation', 255)->nullable();
            $table->decimal('index_actuel', 38, 5)->nullable();
            $table->decimal('index_precedent', 38, 5)->nullable();
            $table->string('conso_cent', 255)->nullable();
            $table->string('groupe_vehi', 255)->nullable();
            $table->string('destination_vehi', 255)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dotation_x');
    }
};
