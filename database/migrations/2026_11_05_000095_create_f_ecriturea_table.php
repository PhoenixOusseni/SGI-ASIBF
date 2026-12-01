<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.F_ECRITUREA.
     */
    public function up(): void
    {
        Schema::create('f_ecriturea', function (Blueprint $table) {
            $table->id();
            $table->decimal('ec_no', 38, 0)->nullable();
            $table->decimal('n_analytique', 38, 0)->nullable();
            $table->decimal('ea_ligne', 38, 0)->nullable();
            $table->string('ca_num', 13)->nullable();
            $table->binary('cbca_num')->nullable();
            $table->decimal('ea_montant', 24, 6)->nullable();
            $table->decimal('ea_quantite', 24, 6)->nullable();
            $table->decimal('cbprot', 38, 0)->nullable();
            $table->decimal('cbmarq', 38, 0)->nullable();
            $table->string('cbcreateur', 4)->nullable();
            $table->dateTime('cbmodification')->nullable();
            $table->decimal('cbreplication', 38, 0)->nullable();
            $table->decimal('cbflag', 38, 0)->nullable();
        });

        DB::statement('ALTER TABLE `f_ecriturea` MODIFY `cbca_num` LONGBLOB NULL');
    }

    public function down(): void
    {
        Schema::dropIfExists('f_ecriturea');
    }
};
