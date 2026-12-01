<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.PRODUITS.
     */
    public function up(): void
    {
        Schema::create('produits', function (Blueprint $table) {
            $table->id();
            $table->string('code_xts', 8)->nullable();
            $table->string('code_sfam', 4)->nullable();
            $table->text('design_xts')->nullable();
            $table->string('unit_xts', 20)->nullable();
            $table->decimal('qute_xts', 20, 3)->nullable()->default(0);
            $table->string('com_etat', 1)->nullable()->default('0');
            $table->decimal('solkar', 20, 0)->nullable();
            $table->string('majkar', 1)->nullable()->default('0');
            $table->string('majreg', 2)->nullable()->default('0');
            $table->dateTime('datereg')->nullable();
            $table->decimal('min_xts', 22, 3)->nullable();
            $table->bigInteger('seuilrev')->nullable();
            $table->bigInteger('valconvert')->nullable()->default(0);
            $table->string('unitconvert', 255)->nullable();
            $table->decimal('pu_xts', 20, 4)->nullable()->default(0);
            $table->string('numseriepneu', 255)->nullable();
            $table->string('desact', 1)->nullable();
            $table->string('f_famille', 150)->nullable();
            $table->string('valcond', 1)->nullable();
            $table->decimal('min_xtsanc', 10, 3)->nullable();
            $table->bigInteger('dellivr_xts')->nullable();
            $table->decimal('cmup_xts', 20, 4)->nullable()->default(0);
            $table->string('user_prod_insert', 50)->nullable();
            $table->dateTime('date_prod_insert')->nullable();
            $table->decimal('stockavmaj', 20, 3)->nullable();
            $table->string('ajoutetatseuil', 1)->nullable();
            $table->string('valetatseuil', 15)->nullable();
            $table->string('lieucommande', 15)->nullable();
            $table->decimal('max_xts', 10, 3)->nullable();
            $table->string('refpiece', 255)->nullable();
            $table->string('marquepiece', 255)->nullable();
            $table->string('etatinv_ag', 15)->nullable()->default('NORMAL');
            $table->decimal('qute_xts_old', 20, 0)->nullable();
            $table->dateTime('date_inventaire')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('produits');
    }
};
