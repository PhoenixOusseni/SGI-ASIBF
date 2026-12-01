<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.ODM_MOYENS_TRANS.
     */
    public function up(): void
    {
        Schema::create('odm_moyens_trans', function (Blueprint $table) {
            $table->id();
            $table->string('code_moyens_trans', 60)->nullable();
            $table->string('code_type_trans', 8)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('odm_moyens_trans');
    }
};
