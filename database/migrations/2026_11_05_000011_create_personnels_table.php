<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.PERSONNELS.
     */
    public function up(): void
    {
        Schema::create('personnels', function (Blueprint $table) {
            $table->id();
            $table->string('matri_emp', 25)->nullable();
            $table->string('nom_emp', 255)->nullable();
            $table->string('prenom_emp', 255)->nullable();
            $table->string('profession', 255)->nullable();
            $table->string('dispo_emp', 1)->nullable()->default('1');
            $table->string('num_cpteemp', 13)->nullable();
            $table->string('sup_matri_emp', 25)->nullable();
            $table->string('telephone', 100)->nullable();
            $table->string('desactiver', 100)->nullable()->default('NON');
            $table->char('categorie', 1)->nullable()->default('A');
            $table->string('date_change_cat', 50)->nullable();
            $table->string('user_change_cat', 30)->nullable();
            $table->string('statut', 15)->nullable()->default('PERMANENT');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('personnels');
    }
};
