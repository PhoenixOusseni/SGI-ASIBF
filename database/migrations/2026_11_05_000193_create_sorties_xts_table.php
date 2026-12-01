<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.SORTIES_XTS.
     */
    public function up(): void
    {
        Schema::create('sorties_xts', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('num_sort')->nullable();
            $table->string('code_xts', 8)->nullable();
            $table->string('maj_sort', 2)->nullable();
            $table->string('val_sort', 2)->nullable();
            $table->decimal('qute_sort', 10, 3)->nullable();
            $table->longText('valid_sort')->nullable();
            $table->string('invalid_sort', 2)->nullable();
            $table->dateTime('date_sort_insert')->nullable();
            $table->dateTime('date_sort_update')->nullable();
            $table->string('user_sort_insert', 25)->nullable();
            $table->string('user_sort_update', 25)->nullable();
            $table->bigInteger('solkartsort')->nullable();
            $table->string('validpatron', 1)->nullable();
            $table->string('observation', 255)->nullable();
            $table->decimal('pu_sort', 20, 4)->nullable();
            $table->decimal('codefamille', 18, 4)->nullable();
            $table->string('numseriepneu', 255)->nullable();
            $table->string('codef', 15)->nullable();
            $table->text('designation_xts')->nullable();
            $table->string('situainv_ag', 1)->nullable();
            $table->dateTime('datesituainv_ag')->nullable();
            $table->decimal('qutesuppr_majstock', 18, 4)->nullable();
            $table->string('comptabilise', 10)->nullable()->default('OUI');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sorties_xts');
    }
};
