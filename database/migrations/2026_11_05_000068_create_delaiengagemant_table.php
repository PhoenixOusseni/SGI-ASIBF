<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.DELAIENGAGEMANT.
     */
    public function up(): void
    {
        Schema::create('delaiengagemant', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('num_del')->nullable();
            $table->decimal('delaidecaiss_fich', 18, 4)->nullable();
            $table->decimal('delaijustif_fich', 18, 4)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('delaiengagemant');
    }
};
