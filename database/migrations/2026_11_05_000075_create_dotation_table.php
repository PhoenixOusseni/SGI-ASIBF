<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.DOTATION.
     */
    public function up(): void
    {
        Schema::create('dotation', function (Blueprint $table) {
            $table->id();
            $table->string('numdotation', 255)->nullable();
            $table->dateTime('datedotation')->nullable();
            $table->string('imma_vehi', 20)->nullable();
            $table->string('matri_emp', 25)->nullable();
            $table->string('val_dot', 20)->nullable()->default('NON_VALIDER');
            $table->string('user_dot', 255)->nullable();
            $table->string('regularisation', 255)->nullable();
            $table->decimal('index_actuel', 20, 5)->nullable();
            $table->decimal('index_precedent', 20, 5)->nullable();
            $table->decimal('conso_cent', 10, 5)->nullable();
            $table->string('groupe_vehi', 255)->nullable();
            $table->string('destination_vehi', 255)->nullable();
            $table->string('type_dot', 150)->nullable();
            $table->decimal('conso100', 18, 4)->nullable();
            $table->string('affect_vehi', 255)->nullable();
            $table->string('num_vehi', 20)->nullable();
            $table->dateTime('date_enreg_dot')->nullable();
            $table->string('user_valid_dot', 20)->nullable();
            $table->dateTime('date_valid_dot')->nullable();
            $table->string('code_nat', 20)->nullable();
            $table->decimal('code_centre_regroup', 18, 4)->nullable()->default(295);
            $table->string('observ_dot', 255)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dotation');
    }
};
