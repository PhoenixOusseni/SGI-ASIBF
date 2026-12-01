<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.F_COMPTEA.
     */
    public function up(): void
    {
        Schema::create('f_comptea', function (Blueprint $table) {
            $table->id();
            $table->decimal('n_analytique', 38, 0)->nullable();
            $table->string('ca_num', 13)->nullable();
            $table->binary('cbca_num')->nullable();
            $table->string('ca_intitule', 50)->nullable();
            $table->decimal('ca_type', 38, 0)->nullable();
            $table->string('ca_classement', 30)->nullable();
            $table->binary('cbca_classement')->nullable();
            $table->string('ca_raccourci', 7)->nullable();
            $table->binary('cbca_raccourci')->nullable();
            $table->decimal('ca_report', 38, 0)->nullable();
            $table->decimal('n_analyse', 38, 0)->nullable();
            $table->decimal('ca_saut', 38, 0)->nullable();
            $table->decimal('ca_sommeil', 38, 0)->nullable();
            $table->dateTime('ca_datecreate')->nullable();
            $table->decimal('ca_domaine', 38, 0)->nullable();
            $table->decimal('ca_achat', 24, 6)->nullable();
            $table->decimal('ca_vente', 24, 6)->nullable();
            $table->decimal('co_no', 38, 0)->nullable();
            $table->decimal('cbco_no', 38, 0)->nullable();
            $table->decimal('ca_statut', 38, 0)->nullable();
            $table->dateTime('ca_datecreationaffaire')->nullable();
            $table->dateTime('ca_dateacceptaffaire')->nullable();
            $table->dateTime('ca_datedebutaffaire')->nullable();
            $table->dateTime('ca_datefinaffaire')->nullable();
            $table->decimal('ca_modefacturation', 38, 0)->nullable();
            $table->decimal('cbprot', 38, 0)->nullable();
            $table->decimal('cbmarq', 38, 0)->nullable();
            $table->string('cbcreateur', 4)->nullable();
            $table->dateTime('cbmodification')->nullable();
            $table->decimal('cbreplication', 38, 0)->nullable();
            $table->decimal('cbflag', 38, 0)->nullable();
        });

        DB::statement('ALTER TABLE `f_comptea` MODIFY `cbca_num` LONGBLOB NULL');
        DB::statement('ALTER TABLE `f_comptea` MODIFY `cbca_classement` LONGBLOB NULL');
        DB::statement('ALTER TABLE `f_comptea` MODIFY `cbca_raccourci` LONGBLOB NULL');
    }

    public function down(): void
    {
        Schema::dropIfExists('f_comptea');
    }
};
