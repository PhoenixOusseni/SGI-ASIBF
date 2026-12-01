<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.PRODUITS_VALORISE.
     */
    public function up(): void
    {
        Schema::create('produits_valorise', function (Blueprint $table) {
            $table->id();
            $table->string('code_xts', 8)->nullable();
            $table->string('code_sfam', 4)->nullable();
            $table->text('design_xts')->nullable();
            $table->string('unit_xts', 20)->nullable();
            $table->decimal('qute_xts', 20, 3)->nullable()->default(0);
            $table->decimal('pu_xts', 20, 4)->nullable()->default(0);
            $table->string('f_famille', 150)->nullable();
            $table->decimal('cmup_xts', 20, 4)->nullable()->default(0);
            $table->dateTime('date_enreg')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('produits_valorise');
    }
};
