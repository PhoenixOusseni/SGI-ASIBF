<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.AUTRES_DESTINATION.
     */
    public function up(): void
    {
        Schema::create('autres_destination', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('code_dest')->nullable();
            $table->string('libelle_dest', 255)->nullable();
            $table->text('observation')->nullable();
            $table->string('ref_soussect', 50)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('autres_destination');
    }
};
