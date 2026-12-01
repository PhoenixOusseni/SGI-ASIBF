<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.FEMIGRATION.
     */
    public function up(): void
    {
        Schema::create('femigration', function (Blueprint $table) {
            $table->id();
            $table->string('ref_mar', 100)->nullable();
            $table->string('num_fich', 100)->nullable();
            $table->decimal('num_chan', 18, 4)->nullable();
            $table->decimal('num_site', 18, 4)->nullable();
            $table->string('refmaranc', 100)->nullable();
            $table->decimal('numchananc', 18, 4)->nullable();
            $table->decimal('numsiteanc', 18, 4)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('femigration');
    }
};
