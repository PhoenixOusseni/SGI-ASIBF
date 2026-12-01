<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.HISTOTABLE.
     */
    public function up(): void
    {
        Schema::create('histotable', function (Blueprint $table) {
            $table->id();
            $table->string('codeprod', 50)->nullable();
            $table->string('maj_imptemp', 2)->nullable();
            $table->string('dejamaj', 2)->nullable();
            $table->string('valid', 2)->nullable();
            $table->string('utilisateur', 25)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('histotable');
    }
};
