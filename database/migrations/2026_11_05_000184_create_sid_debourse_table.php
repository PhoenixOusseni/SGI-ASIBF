<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.SID_DEBOURSE.
     */
    public function up(): void
    {
        Schema::create('sid_debourse', function (Blueprint $table) {
            $table->id();
            $table->string('ref_mar', 255)->nullable();
            $table->string('abbrev_mar', 255)->nullable();
            $table->string('intitule_mar', 255)->nullable();
            $table->string('lib_chan', 255)->nullable();
            $table->string('centre_interet', 255)->nullable();
            $table->string('centre_regroup', 255)->nullable();
            $table->string('typecentre', 255)->nullable();
            $table->decimal('somme', 18, 4)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sid_debourse');
    }
};
