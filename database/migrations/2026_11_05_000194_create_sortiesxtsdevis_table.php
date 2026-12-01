<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.SORTIESXTSDEVIS.
     */
    public function up(): void
    {
        Schema::create('sortiesxtsdevis', function (Blueprint $table) {
            $table->id();
            $table->string('code_xts', 8)->nullable();
            $table->integer('num_sort')->nullable();
            $table->bigInteger('pu_sort')->nullable();
            $table->decimal('qute_sort', 10, 3)->nullable();
            $table->dateTime('date_sort_insert')->nullable();
            $table->dateTime('date_sort_update')->nullable();
            $table->string('user_sort_insert', 25)->nullable();
            $table->string('user_sort_update', 25)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sortiesxtsdevis');
    }
};
