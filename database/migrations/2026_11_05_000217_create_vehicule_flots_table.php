<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.VEHICULE_FLOTS.
     */
    public function up(): void
    {
        Schema::create('vehicule_flots', function (Blueprint $table) {
            $table->bigInteger('id')->primary();
            $table->string('num_vehi', 50)->nullable();
            $table->decimal('id_flot', 18, 4)->nullable();
            $table->decimal('prime_ttc', 20, 3)->nullable();
            $table->decimal('prime_ht', 20, 3)->nullable();
            $table->dateTime('date_insert')->nullable()->useCurrent();
            $table->string('user_insert', 50)->nullable();
            $table->string('exclude_user', 50)->nullable();
            $table->dateTime('exclude_date')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vehicule_flots');
    }
};
