<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.POSTUSOUSSECT.
     */
    public function up(): void
    {
        Schema::create('postusoussect', function (Blueprint $table) {
            $table->id();
            $table->string('ref_post', 25)->nullable();
            $table->string('sou_ref_soussect', 50)->nullable();
            $table->string('ref_soussect', 50)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('postusoussect');
    }
};
