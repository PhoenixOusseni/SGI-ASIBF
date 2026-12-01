<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.AGENT_UTIL.
     */
    public function up(): void
    {
        Schema::create('agent_util', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('code')->nullable();
            $table->string('nom', 50)->nullable();
            $table->string('prenom', 100)->nullable();
            $table->string('nom_utilsateur', 20)->nullable();
            $table->string('matri_emp', 25)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('agent_util');
    }
};
