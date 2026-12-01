<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.GENRE.
     */
    public function up(): void
    {
        Schema::create('genre', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('code_genr')->nullable();
            $table->string('intitule_gen', 200)->nullable();
            $table->decimal('prix_jour', 18, 4)->nullable();
            $table->string('abbrev_genre', 20)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('genre');
    }
};
