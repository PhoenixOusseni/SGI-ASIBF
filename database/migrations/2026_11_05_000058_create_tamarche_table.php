<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.TAMARCHE.
     */
    public function up(): void
    {
        Schema::create('tamarche', function (Blueprint $table) {
            $table->id();
            $table->string('ref_mar', 255)->nullable();
            $table->string('code_mou', 16)->nullable();
            $table->string('code_pays', 16)->nullable();
            $table->text('intitule_mar')->nullable();
            $table->string('finance', 255)->nullable();
            $table->decimal('montantht_mar', 20, 0)->nullable();
            $table->decimal('montanttt_mar', 20, 0)->nullable();
            $table->integer('delaiexe_mar')->nullable();
            $table->string('valdelai', 5)->nullable();
            $table->dateTime('datenotifp_mar')->nullable();
            $table->dateTime('datesign_mar')->nullable();
            $table->dateTime('dateenreg_mar')->nullable();
            $table->dateTime('dateos_mar')->nullable();
            $table->dateTime('datefin_mar')->nullable();
            $table->string('regime_mar', 50)->nullable();
            $table->integer('tavance')->nullable();
            $table->decimal('avdem_mar', 20, 0)->nullable();
            $table->dateTime('dateavdem_mar')->nullable();
            $table->string('tchoix', 1)->nullable();
            $table->integer('texe')->nullable();
            $table->decimal('valbexe_mar', 20, 0)->nullable();
            $table->integer('delgar_mar')->nullable();
            $table->string('valdelg', 5)->nullable()->default('Mois');
            $table->dateTime('daterecep_mar')->nullable();
            $table->dateTime('datereced_mar')->nullable();
            $table->string('etat_mar', 20)->nullable();
            $table->string('desc_mar', 255)->nullable();
            $table->string('type_mar', 255)->nullable();
            $table->string('abbrev_mar', 255)->nullable();
            $table->dateTime('daterecepprev_mar')->nullable();
            $table->string('bureaucontr_mar', 255)->nullable();
            $table->dateTime('datecbe_mar')->nullable();
            $table->integer('numanmar')->nullable();
            $table->integer('numtotmar')->nullable();
            $table->string('annee_mar', 7)->nullable();
            $table->string('type1_mar', 15)->nullable();
            $table->string('encours', 1)->nullable();
            $table->integer('tauxmaximp_mar')->nullable();
            $table->dateTime('daterecedtheo_mar')->nullable();
            $table->decimal('montantmaximp_mar', 18, 4)->nullable();
            $table->string('btlm', 1)->nullable();
            $table->string('bmlm', 1)->nullable();
            $table->dateTime('datedemrd')->nullable();
            $table->dateTime('datedemrp')->nullable();
            $table->dateTime('datedemcbe')->nullable();
            $table->string('visible_mar', 3)->nullable();
            $table->string('retgarantie', 4)->nullable();
            $table->decimal('tauxretgarantie', 10, 3)->nullable();
            $table->string('num_cptemar', 13)->nullable();
            $table->string('cautbonexec', 3)->nullable();
            $table->decimal('tauxbonexec', 10, 3)->nullable();
            $table->string('cautavandem', 3)->nullable();
            $table->decimal('tauxavandem', 10, 3)->nullable();
            $table->string('ref_mar_moe', 255)->nullable();
            $table->string('mou_mar', 255)->nullable();
            $table->string('moe_mar', 255)->nullable();
            $table->integer('delai_init')->nullable();
            $table->string('valdelai_init', 4)->nullable();
            $table->decimal('montantht_mar_init', 20, 0)->nullable();
            $table->decimal('montanttc_mar_init', 20, 0)->nullable();
            $table->string('mou_delegue_mar', 255)->nullable();
            $table->string('banque_retgarantie', 255)->nullable();
            $table->string('ref_cautionretgar', 100)->nullable();
            $table->string('type_renumeration', 100)->nullable();
            $table->string('code_mou_delegue', 16)->nullable();
            $table->string('banque_bonexec', 255)->nullable();
            $table->string('ref_bonexec', 255)->nullable();
            $table->string('banque_avance_dem', 255)->nullable();
            $table->string('ref_avancedem', 255)->nullable();
            $table->decimal('distance_km', 18, 4)->nullable();
            $table->string('num_cptemargnle', 13)->nullable();
            $table->bigInteger('nbrejrspaiefacture')->nullable();
            $table->string('banquelocal_facture', 255)->nullable();
            $table->string('banquedevise_facture', 255)->nullable();
            $table->decimal('tauxbanquelocal', 10, 3)->nullable();
            $table->decimal('tauxbanquedevise', 10, 3)->nullable();
            $table->string('num_cptebanquelocal', 15)->nullable();
            $table->string('num_cptebanquedevise', 15)->nullable();
            $table->dateTime('datesuspension_mar')->nullable();
            $table->decimal('montantpenalite_mar', 20, 3)->nullable();
            $table->string('province_mar', 5)->nullable()->default('NON');
            $table->binary('img_rp')->nullable();
        });

        DB::statement('ALTER TABLE `tamarche` MODIFY `img_rp` LONGBLOB NULL');
    }

    public function down(): void
    {
        Schema::dropIfExists('tamarche');
    }
};
