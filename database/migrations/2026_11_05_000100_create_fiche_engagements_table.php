<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.FICHE_ENGAGEMENTS.
     */
    public function up(): void
    {
        Schema::create('fiche_engagements', function (Blueprint $table) {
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
            $table->bigInteger('mreliquat_fich')->nullable()->default(0);
            $table->bigInteger('mrembours_fich')->nullable()->default(0);
            $table->string('descripti_fich', 255)->nullable();
            $table->dateTime('dateliq_fich')->nullable();
            $table->bigInteger('neant')->nullable()->default(0);
            $table->string('vdecaiss', 1)->nullable()->default('0');
            $table->string('vjustif', 1)->nullable()->default('0');
            $table->string('vliquid', 1)->nullable()->default('0');
            $table->string('valdecaiss', 1)->nullable()->default('0');
            $table->string('valjustif', 1)->nullable()->default('0');
            $table->string('valliquid', 1)->nullable()->default('0');
            $table->string('vreliquat', 1)->nullable()->default('0');
            $table->string('vremb', 1)->nullable()->default('0');
            $table->string('vneant', 1)->nullable()->default('0');
            $table->string('matriinit_fich', 25)->nullable();
            $table->dateTime('dateinsert_fich')->nullable();
            $table->string('userinsert_fich', 50)->nullable();
            $table->string('modif_fich', 1)->nullable()->default('0');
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
            $table->string('etat_fiche', 20)->nullable()->default('SAISIE');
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
            $table->string('imprime', 3)->nullable()->default('NON');
            $table->string('chefinsert_fich', 50)->nullable();
            $table->dateTime('dateinschef_fich')->nullable();
            $table->dateTime('dateinsctrl_fich')->nullable();
            $table->dateTime('dateinscompta_fich')->nullable();
            $table->string('ctrlinsert_fich', 50)->nullable();
            $table->string('comptainsert_fich', 50)->nullable();
            $table->string('code_nat', 15)->nullable();
            $table->string('code_trx', 15)->nullable();
            $table->string('num_per', 12)->nullable();
            $table->string('magasin', 10)->nullable();
            $table->bigInteger('index_act')->nullable();
            $table->bigInteger('index_prec')->nullable();
            $table->string('matri_percep', 20)->nullable();
            $table->string('ref_decl', 100)->nullable();
            $table->string('centre_douane', 20)->nullable();
            $table->string('code_centre_interet_ancien', 20)->nullable();
            $table->string('code_centre_regroup', 20)->nullable();
            $table->string('anneedep_fich', 4)->nullable();
            $table->string('ref_odm', 50)->nullable();
            $table->string('date_temps', 100)->nullable();
            $table->string('date_decis_chef_section_temps', 100)->nullable();
            $table->string('date_decis_compta_temps', 100)->nullable();
            $table->string('date_decis_control_temps', 100)->nullable();
            $table->string('date_ctrl_prix', 100)->nullable();
            $table->string('matri_ctrl_prix', 50)->nullable();
            $table->dateTime('datesignature_fich')->nullable();
            $table->string('vsignature', 1)->nullable()->default('0');
            $table->string('userinsert_signature', 30)->nullable();
            $table->dateTime('dateinsert_signature')->nullable();
            $table->string('banque', 20)->nullable();
            $table->string('num_cheque', 20)->nullable();
            $table->string('numproform_fich', 50)->nullable();
            $table->dateTime('dateproform_fich')->nullable();
            $table->string('etatmajfe', 2)->nullable()->default('0');
            $table->string('porteur_cheque', 150)->nullable();
            $table->string('tel_porteur_cheque', 20)->nullable();
            $table->decimal('num_piece_caisse', 18, 4)->nullable()->default(0);
            $table->decimal('tva', 18, 4)->nullable();
            $table->decimal('retenue', 18, 4)->nullable();
            $table->string('newrefmar', 25)->nullable();
            $table->bigInteger('newnunchan')->nullable();
            $table->string('newnumsite', 10)->nullable();
            $table->string('comptabilise', 10)->nullable()->default('OUI');
            $table->string('budget_fe', 5)->nullable()->default('OUI');
            $table->string('numerofacture_fich', 50)->nullable();
            $table->dateTime('datefacture_fich')->nullable();
            $table->string('type_facture', 1)->nullable()->default('F');
            $table->string('sys_c00116_24101013:54:24$', 25)->nullable();
            $table->string('sys_c00118_24101014:03:47$', 10)->nullable();
            $table->string('sys_c00119_24101015:54:04$', 5)->nullable();
            $table->string('sys_c00117_24101014:01:30$', 10)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fiche_engagements');
    }
};
