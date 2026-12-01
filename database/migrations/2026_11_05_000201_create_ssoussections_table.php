<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.SSOUSSECTIONS.
     */
    public function up(): void
    {
        Schema::create('ssoussections', function (Blueprint $table) {
            $table->id();
            $table->string('ref_soussect', 50)->nullable();
            $table->string('sou_ref_soussect', 50)->nullable();
            $table->string('lib_soussect', 200)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ssoussections');
    }
};
