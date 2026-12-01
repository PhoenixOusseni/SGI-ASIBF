<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.APPARTIENT.
     */
    public function up(): void
    {
        Schema::create('appartient', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('numeq')->nullable();
            $table->string('num_jour', 25)->nullable();
            $table->dateTime('date_dentre')->nullable();
            $table->char('date_dsortie', 10)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('appartient');
    }
};
