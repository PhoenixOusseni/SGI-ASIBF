<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.POSTULANTS.
     */
    public function up(): void
    {
        Schema::create('postulants', function (Blueprint $table) {
            $table->id();
            $table->string('ref_post', 25)->nullable();
            $table->string('nompren_post', 255)->nullable();
            $table->string('autreinfo_post', 255)->nullable();
            $table->string('sexe_post', 1)->nullable();
            $table->dateTime('exp_postsec')->nullable();
            $table->bigInteger('age_post')->nullable();
            $table->string('tel_post', 100)->nullable();
            $table->string('dip_div', 1)->nullable();
            $table->string('dip_cepe', 1)->nullable();
            $table->string('dip_bepc', 1)->nullable();
            $table->string('dip_cap', 1)->nullable();
            $table->string('dip_bep', 1)->nullable();
            $table->string('dip_bac', 1)->nullable();
            $table->string('dip_dut', 1)->nullable();
            $table->string('dip_lic', 1)->nullable();
            $table->string('dip_mai', 1)->nullable();
            $table->string('dip_ing', 1)->nullable();
            $table->string('dip_des', 1)->nullable();
            $table->string('dip_dea', 1)->nullable();
            $table->string('dip_doc', 1)->nullable();
            $table->string('niv_ill', 1)->nullable();
            $table->string('niv_pri', 1)->nullable();
            $table->string('niv_3em', 1)->nullable();
            $table->string('niv_tle', 1)->nullable();
            $table->string('niv_ba1', 1)->nullable();
            $table->string('niv_ba2', 1)->nullable();
            $table->string('niv_ba3', 1)->nullable();
            $table->string('niv_ba4', 1)->nullable();
            $table->string('niv_bap', 1)->nullable();
            $table->string('dipdiv', 25)->nullable();
            $table->string('dipcepe', 25)->nullable();
            $table->string('dipbepc', 25)->nullable();
            $table->string('dipcap', 25)->nullable();
            $table->string('dipbep', 25)->nullable();
            $table->string('dipbac', 25)->nullable();
            $table->string('dipdut', 25)->nullable();
            $table->string('diplic', 25)->nullable();
            $table->string('dipmai', 25)->nullable();
            $table->string('dipdess', 25)->nullable();
            $table->string('diping', 25)->nullable();
            $table->string('dipdea', 25)->nullable();
            $table->string('dipdoc', 25)->nullable();
            $table->string('niveau', 255)->nullable();
            $table->dateTime('dip_divan')->nullable();
            $table->dateTime('dip_cepan')->nullable();
            $table->dateTime('dip_bepcan')->nullable();
            $table->dateTime('dip_capan')->nullable();
            $table->dateTime('dip_bepan')->nullable();
            $table->dateTime('dip_bacan')->nullable();
            $table->dateTime('dip_dutan')->nullable();
            $table->dateTime('dip_lican')->nullable();
            $table->dateTime('dip_maian')->nullable();
            $table->dateTime('dip_ingan')->nullable();
            $table->dateTime('dip_desan')->nullable();
            $table->dateTime('dip_deaan')->nullable();
            $table->dateTime('dip_docan')->nullable();
            $table->string('entretien1', 255)->nullable();
            $table->string('noteent1', 10)->nullable();
            $table->string('entretien2', 255)->nullable();
            $table->string('noteent2', 10)->nullable();
            $table->string('dejarecu', 1)->nullable();
            $table->string('permis', 50)->nullable();
            $table->string('anpermis', 4)->nullable();
            $table->string('etatrejdoss', 1)->nullable();
            $table->string('etatrecentre', 1)->nullable();
            $table->string('etatretenue', 1)->nullable();
            $table->dateTime('naiss_post')->nullable();
            $table->string('typedem', 10)->nullable();
            $table->string('numerocnib', 25)->nullable();
            $table->string('noteent1c', 10)->nullable();
            $table->string('noteent2c', 10)->nullable();
            $table->dateTime('date_depot')->nullable();
            $table->string('observcomp', 255)->nullable();
            $table->dateTime('exp_postuni')->nullable();
            $table->dateTime('exp_postsup')->nullable();
            $table->dateTime('exp_postpri')->nullable();
            $table->dateTime('exp_postsn')->nullable();
            $table->string('noteent1s', 10)->nullable();
            $table->string('noteent2s', 10)->nullable();
            $table->string('notetle', 10)->nullable();
            $table->string('note1ere', 10)->nullable();
            $table->string('note1eran', 10)->nullable();
            $table->string('note2eman', 10)->nullable();
            $table->dateTime('expt1deb')->nullable();
            $table->dateTime('expt1fin')->nullable();
            $table->dateTime('expt2deb')->nullable();
            $table->dateTime('expt2fin')->nullable();
            $table->dateTime('expt3deb')->nullable();
            $table->dateTime('expt3fin')->nullable();
            $table->string('etatattente', 1)->nullable();
            $table->string('avisetatattente', 50)->nullable();
            $table->string('noteattente', 10)->nullable();
            $table->string('user_insert', 50)->nullable();
            $table->string('user_update', 50)->nullable();
            $table->dateTime('date_update')->nullable();
            $table->string('special_post', 255)->nullable();
            $table->string('entrep_post', 255)->nullable();
            $table->string('vprim', 5)->nullable();
            $table->string('vsec', 5)->nullable();
            $table->string('vbac', 5)->nullable();
            $table->string('serie_post', 10)->nullable();
            $table->decimal('taille_post', 4, 3)->nullable();
            $table->string('nomtemoin1_post', 100)->nullable();
            $table->string('fonctemoin1_post', 100)->nullable();
            $table->string('teltemoin1_post', 10)->nullable();
            $table->string('nomtemoin2_post', 100)->nullable();
            $table->string('fonctemoin2_post', 100)->nullable();
            $table->string('teltemoin2_post', 10)->nullable();
            $table->string('nomurgence_post', 100)->nullable();
            $table->string('foncurgence_post', 100)->nullable();
            $table->string('telurgence_post', 10)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('postulants');
    }
};
