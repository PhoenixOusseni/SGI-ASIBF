<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.ENTREES_XTS.
     */
    public function up(): void
    {
        Schema::create('entrees_xts', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('num_ent')->nullable();
            $table->string('code_xts', 8)->nullable();
            $table->decimal('qute_ent', 20, 3)->nullable();
            $table->string('val_ent', 2)->nullable();
            $table->string('majcmup', 2)->nullable();
            $table->decimal('coeff', 8, 3)->nullable();
            $table->dateTime('date_ent_insert')->nullable();
            $table->dateTime('date_ent_update')->nullable();
            $table->string('user_ent_insert', 25)->nullable();
            $table->string('user_ent_update', 25)->nullable();
            $table->bigInteger('solkartent')->nullable();
            $table->string('maj_ent', 2)->nullable();
            $table->string('observation', 255)->nullable();
            $table->decimal('pu_ent', 20, 4)->nullable()->default(0);
            $table->decimal('codefamille', 18, 4)->nullable();
            $table->string('numseriepneu', 255)->nullable();
            $table->string('codef', 15)->nullable();
            $table->string('numcom_drs', 150)->nullable();
            $table->string('unit_art', 20)->nullable();
            $table->decimal('qutesuppr_majstock', 18, 4)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('entrees_xts');
    }
};
