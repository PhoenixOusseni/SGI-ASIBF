<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.APPROS.
     */
    public function up(): void
    {
        Schema::create('appros', function (Blueprint $table) {
            $table->id();
            $table->string('num_appro', 30)->nullable();
            $table->dateTime('date_appro')->nullable();
            $table->decimal('qute_appro', 8, 3)->nullable();
            $table->decimal('indprec', 20, 0)->nullable();
            $table->decimal('indsuiv', 20, 0)->nullable();
            $table->string('nom_sta', 10)->nullable();
            $table->string('imma_vehi', 20)->nullable();
            $table->string('lib_car', 10)->nullable();
            $table->decimal('prix_carb', 8, 3)->nullable();
            $table->decimal('conso100', 8, 3)->nullable();
            $table->string('maj', 1)->nullable()->default('0');
            $table->string('numfact', 150)->nullable()->default('0');
            $table->string('affect_vehi', 150)->nullable();
            $table->string('tpe_vehi', 10)->nullable();
            $table->string('matri_emp', 25)->nullable();
            $table->string('regularisation', 255)->nullable();
            $table->string('user_dot', 255)->nullable();
            $table->string('destination_vehi', 255)->nullable();
            $table->string('valgipd', 1)->nullable()->default('0');
            $table->string('codegipd', 15)->nullable();
            $table->dateTime('date_insert')->nullable();
            $table->string('num_vehi', 20)->nullable();
            $table->string('num_chan', 20)->nullable();
            $table->string('num_site', 20)->nullable();
            $table->string('type_destination', 20)->nullable();
            $table->string('etat_appros', 20)->nullable()->default('NON_VALIDER');
            $table->string('matri_emp_affect', 20)->nullable();
            $table->string('user_update', 20)->nullable();
            $table->dateTime('date_update')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('appros');
    }
};
