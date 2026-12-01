<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.SITE.
     */
    public function up(): void
    {
        Schema::create('site', function (Blueprint $table) {
            $table->id();
            $table->string('numsite', 50)->nullable();
            $table->bigInteger('num_chan')->nullable();
            $table->string('code_site', 150)->nullable();
            $table->string('lib_sit', 80)->nullable();
            $table->string('lieu_site', 150)->nullable();
            $table->string('num_cptesite', 13)->nullable();
            $table->bigInteger('niv_exec_site')->nullable();
            $table->string('etat_site', 50)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('site');
    }
};
