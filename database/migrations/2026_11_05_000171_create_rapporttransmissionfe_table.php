<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.RAPPORTTRANSMISSIONFE.
     */
    public function up(): void
    {
        Schema::create('rapporttransmissionfe', function (Blueprint $table) {
            $table->id();
            $table->string('num_fich', 255)->nullable();
            $table->decimal('num_rap', 18, 4)->nullable();
            $table->dateTime('date_rap')->nullable();
            $table->string('usertrans_rap', 50)->nullable();
            $table->dateTime('date_fich')->nullable();
            $table->decimal('montant_fich', 18, 4)->nullable();
            $table->dateTime('datetrans_rap')->nullable();
            $table->dateTime('datercep_rap')->nullable();
            $table->string('userecep_rap', 50)->nullable();
            $table->string('sens_rap', 150)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rapporttransmissionfe');
    }
};
