<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.RECUPRATIO.
     */
    public function up(): void
    {
        Schema::create('recupratio', function (Blueprint $table) {
            $table->id();
            $table->decimal('idratio', 18, 4)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('recupratio');
    }
};
