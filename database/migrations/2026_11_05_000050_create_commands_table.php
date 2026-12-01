<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.COMMANDS.
     */
    public function up(): void
    {
        Schema::create('commands', function (Blueprint $table) {
            $table->id();
            $table->decimal('num_cmd', 18, 4)->nullable();
            $table->decimal('nb_colis', 18, 4)->nullable();
            $table->decimal('montant_cmd', 18, 4)->nullable();
            $table->string('ref_mar', 20)->nullable();
            $table->string('num_chan', 20)->nullable();
            $table->string('statut', 20)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('commands');
    }
};
