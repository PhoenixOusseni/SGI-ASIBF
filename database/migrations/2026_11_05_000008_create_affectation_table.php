<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.AFFECTATION.
     */
    public function up(): void
    {
        Schema::create('affectation', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('numeq')->nullable();
            $table->string('numsite', 50)->nullable();
            $table->string('num_per', 12)->nullable();
            $table->dateTime('date_daffect')->nullable();
            $table->text('travaux_aff')->nullable();
            $table->decimal('duree', 38, 0)->nullable();
            $table->string('observations', 255)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('affectation');
    }
};
