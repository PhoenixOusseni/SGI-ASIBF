<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.TRANSFERTS.
     */
    public function up(): void
    {
        Schema::create('transferts', function (Blueprint $table) {
            $table->id();
            $table->integer('num_transf')->nullable();
            $table->dateTime('date_transf')->nullable();
            $table->string('user_transf', 20)->nullable();
            $table->text('observation')->nullable();
            $table->string('etat_transf', 20)->nullable();
            $table->string('code_mag_depart', 25)->nullable();
            $table->string('code_mag_arrive', 25)->nullable();
            $table->dateTime('date_validation')->nullable();
            $table->string('user_valid_transf', 20)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transferts');
    }
};
