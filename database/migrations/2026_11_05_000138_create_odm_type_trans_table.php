<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.ODM_TYPE_TRANS.
     */
    public function up(): void
    {
        Schema::create('odm_type_trans', function (Blueprint $table) {
            $table->id();
            $table->string('code_type_trans', 8)->nullable();
            $table->string('lib_type_trans', 50)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('odm_type_trans');
    }
};
