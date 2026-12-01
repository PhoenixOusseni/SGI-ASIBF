<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.GIPD_DOTATIONS.
     */
    public function up(): void
    {
        Schema::create('gipd_dotations', function (Blueprint $table) {
            $table->id();
            $table->string('numdotation', 255)->nullable();
            $table->dateTime('datedotation')->nullable();
            $table->string('num_vehi', 20)->nullable();
            $table->string('imma_vehi', 20)->nullable();
            $table->string('matri_emp', 25)->nullable();
            $table->decimal('val_dot', 38, 0)->nullable()->default(0);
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
            $table->string('code_centre_regroup', 20)->nullable()->default('295');
            $table->string('observ_dot', 255)->nullable();
            $table->string('confirm_dot', 15)->nullable()->default('NON_CONFIRMER');
            $table->string('userconfirm_dot', 15)->nullable();
            $table->dateTime('dateconfirm_dot')->nullable();
            $table->string('num_inter', 20)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gipd_dotations');
    }
};
