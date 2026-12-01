<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.PRODUITS_MARCHE.
     */
    public function up(): void
    {
        Schema::create('produits_marche', function (Blueprint $table) {
            $table->id();
            $table->decimal('qute_imp', 10, 3)->nullable();
            $table->string('ref_mar', 255)->nullable();
            $table->string('code_xts', 6)->nullable();
            $table->string('groupecolis', 255)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('produits_marche');
    }
};
