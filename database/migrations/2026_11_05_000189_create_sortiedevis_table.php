<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.SORTIEDEVIS.
     */
    public function up(): void
    {
        Schema::create('sortiedevis', function (Blueprint $table) {
            $table->id();
            $table->integer('num_sort')->nullable();
            $table->string('lib_produit', 240)->nullable();
            $table->string('codeproduit', 10)->nullable();
            $table->dateTime('datedevis')->nullable();
            $table->decimal('frais', 20, 3)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sortiedevis');
    }
};
