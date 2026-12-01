<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.RECHERCHE_FE.
     */
    public function up(): void
    {
        Schema::create('recherche_fe', function (Blueprint $table) {
            $table->id();
            $table->string('num_fich', 255)->nullable();
            $table->dateTime('date_fich')->nullable();
            $table->string('nat_fich', 100)->nullable();
            $table->string('recu_fich', 100)->nullable();
            $table->string('nomaff_fich', 255)->nullable();
            $table->string('affect_fich', 255)->nullable();
            $table->string('percep_fich', 255)->nullable();
            $table->decimal('montant_fich', 20, 3)->nullable();
            $table->dateTime('datepercep_fich')->nullable();
            $table->dateTime('datejustif_fich')->nullable();
            $table->bigInteger('mreliquat_fich')->nullable();
            $table->bigInteger('mrembours_fich')->nullable();
            $table->string('descripti_fich', 255)->nullable();
            $table->dateTime('dateliq_fich')->nullable();
            $table->bigInteger('neant')->nullable();
            $table->string('vdecaiss', 1)->nullable();
            $table->string('vjustif', 1)->nullable();
            $table->string('vliquid', 1)->nullable();
            $table->string('valdecaiss', 1)->nullable();
            $table->string('valjustif', 1)->nullable();
            $table->string('valliquid', 1)->nullable();
            $table->string('vreliquat', 1)->nullable();
            $table->string('vremb', 1)->nullable();
            $table->string('vneant', 1)->nullable();
            $table->string('matriinit_fich', 25)->nullable();
            $table->dateTime('dateinsert_fich')->nullable();
            $table->string('userinsert_fich', 50)->nullable();
            $table->string('modif_fich', 1)->nullable();
            $table->string('userdecaiss', 50)->nullable();
            $table->dateTime('userdecaissdate')->nullable();
            $table->string('userjustif', 50)->nullable();
            $table->dateTime('userjustifdate')->nullable();
            $table->string('userliquid', 50)->nullable();
            $table->dateTime('userliquiddate')->nullable();
            $table->string('sectionben_fich', 150)->nullable();
            $table->string('nomequipe_fich', 150)->nullable();
            $table->string('periode_fich', 150)->nullable();
            $table->string('destifinal_fich', 150)->nullable();
            $table->string('matriben_fich', 25)->nullable();
            $table->string('sectiondem_fich', 255)->nullable();
            $table->string('destination_fich', 255)->nullable();
            $table->string('sectioninit_fich', 255)->nullable();
            $table->string('dem_fich', 255)->nullable();
            $table->string('matridem_fich', 255)->nullable();
            $table->string('numdef_fich', 255)->nullable();
            $table->string('pays_fich', 255)->nullable();
            $table->string('ref_mar', 255)->nullable();
            $table->bigInteger('num_chan')->nullable();
            $table->string('num_ouvrage', 20)->nullable();
            $table->string('num_vehi', 20)->nullable();
            $table->string('num_site', 50)->nullable();
            $table->bigInteger('code_destination')->nullable();
            $table->string('init_fich', 255)->nullable();
            $table->string('matri_emp', 25)->nullable();
            $table->string('type_destination', 20)->nullable();
            $table->bigInteger('numero_equip')->nullable();
            $table->string('etat_fiche', 20)->nullable();
            $table->string('chef_sect_matri_emp', 25)->nullable();
            $table->string('control_matri_emp', 25)->nullable();
            $table->string('compta_matri_emp', 25)->nullable();
            $table->dateTime('date_decis_chef_section')->nullable();
            $table->string('approb_chef_section', 1)->nullable();
            $table->string('approb_compta', 1)->nullable();
            $table->string('approb_controle', 1)->nullable();
            $table->dateTime('date_decis_control')->nullable();
            $table->dateTime('date_decis_compta')->nullable();
            $table->text('observation')->nullable();
            $table->string('code_fiche_feb', 20)->nullable();
            $table->string('code_fsseur', 25)->nullable();
            $table->decimal('mt_reel_fich', 20, 3)->nullable();
            $table->string('imprime', 3)->nullable();
            $table->string('chefinsert_fich', 50)->nullable();
            $table->dateTime('dateinschef_fich')->nullable();
            $table->dateTime('dateinsctrl_fich')->nullable();
            $table->dateTime('dateinscompta_fich')->nullable();
            $table->string('ctrlinsert_fich', 50)->nullable();
            $table->string('comptainsert_fich', 50)->nullable();
            $table->string('code_nat', 15)->nullable();
            $table->string('code_trx', 15)->nullable();
            $table->string('num_per', 12)->nullable();
            $table->string('code_scentre_interet', 20)->nullable();
            $table->string('code_sscentre_interet', 20)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('recherche_fe');
    }
};
