<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.BUDGETFE_SECTION.
     */
    public function up(): void
    {
        Schema::create('budgetfe_section', function (Blueprint $table) {
            $table->id();
            $table->string('num_bdg', 25)->nullable();
            $table->string('ref_sect', 50)->nullable();
            $table->decimal('montantalloue_bdg', 20, 0)->nullable();
            $table->string('userinsert_bdg', 15)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('budgetfe_section');
    }
};
