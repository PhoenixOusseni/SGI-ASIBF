<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.BUDGETFE.
     */
    public function up(): void
    {
        Schema::create('budgetfe', function (Blueprint $table) {
            $table->id();
            $table->string('num_bdg', 25)->nullable();
            $table->string('codeperi_bdg', 50)->nullable();
            $table->dateTime('date_bdg')->nullable();
            $table->decimal('montant_bdg', 20, 0)->nullable();
            $table->string('numod_bdg', 10)->nullable();
            $table->string('userinsert_bdg', 15)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('budgetfe');
    }
};
