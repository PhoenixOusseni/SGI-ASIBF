<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.TPRODETAT.
     */
    public function up(): void
    {
        Schema::create('tprodetat', function (Blueprint $table) {
            $table->id();
            $table->string('imma_vehi', 20)->nullable();
            $table->string('maj_imptemp', 1)->nullable();
            $table->string('deja_maj', 1)->nullable();
            $table->string('valid', 1)->nullable();
            $table->string('utilisateur', 255)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tprodetat');
    }
};
