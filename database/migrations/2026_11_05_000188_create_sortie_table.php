<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.SORTIE.
     */
    public function up(): void
    {
        Schema::create('sortie', function (Blueprint $table) {
            $table->id();
            $table->char('num_sortie', 12)->nullable();
            $table->string('numsite', 50)->nullable();
            $table->string('num_vehi', 20)->nullable();
            $table->dateTime('dated_sortie')->nullable();
            $table->dateTime('dater_proba')->nullable();
            $table->dateTime('dater_effect')->nullable();
            $table->char('point_depart', 60)->nullable();
            $table->string('point_arrive', 60)->nullable();
            $table->text('motif_sortie')->nullable();
            $table->string('code_garage', 50)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sortie');
    }
};
