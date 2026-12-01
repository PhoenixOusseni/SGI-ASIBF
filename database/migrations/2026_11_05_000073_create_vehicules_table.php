<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.VEHICULES.
     */
    public function up(): void
    {
        Schema::create('vehicules', function (Blueprint $table) {
            $table->id();
            $table->string('num_vehi', 20)->nullable();
            $table->string('ref_grp', 3)->nullable();
            $table->string('imma_vehi', 30)->nullable();
            $table->string('marq_vehi', 70)->nullable();
            $table->string('coul_vehi', 15)->nullable();
            $table->string('carb_vehi', 15)->nullable();
            $table->string('puiss_vehi', 3)->nullable();
            $table->string('ech_vehi', 3)->nullable();
            $table->string('classe_vehi', 2)->nullable();
            $table->string('grp_vehi', 50)->nullable();
            $table->decimal('nivconso', 10, 3)->nullable();
            $table->string('typeconso', 10)->nullable();
            $table->string('dispo_vehi', 1)->nullable();
            $table->decimal('puissance_vehi', 18, 4)->nullable();
            $table->dateTime('proc_vis')->nullable();
            $table->decimal('periodicite', 18, 4)->nullable();
            $table->dateTime('der_vis')->nullable();
            $table->string('etat_vis', 2)->nullable()->default('0');
            $table->string('situa_vehi', 1)->nullable();
            $table->string('tpe_vehi', 1)->nullable();
            $table->dateTime('date_acqui')->nullable();
            $table->dateTime('dateden_assur')->nullable();
            $table->dateTime('dateproc_assur')->nullable();
            $table->string('present_parc', 1)->nullable();
            $table->string('num_cptevehi', 13)->nullable();
            $table->bigInteger('code_genr')->nullable();
            $table->dateTime('date_immatriculation')->nullable();
            $table->string('modele', 100)->nullable();
            $table->string('numserie', 50)->nullable();
            $table->string('designation_veh', 255)->nullable();
            $table->string('chemin_carte', 100)->nullable();
            $table->decimal('prix_loc_jour', 20, 3)->nullable()->default(0);
            $table->decimal('prix_loc_mois', 20, 3)->nullable()->default(0);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vehicules');
    }
};
