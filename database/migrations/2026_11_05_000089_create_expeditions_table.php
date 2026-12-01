<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table source Oracle ASIBF.EXPEDITIONS.
     */
    public function up(): void
    {
        Schema::create('expeditions', function (Blueprint $table) {
            $table->id();
            $table->string('num_expd', 30)->nullable();
            $table->integer('nb_conteneurs')->nullable();
            $table->dateTime('date_depart')->nullable();
            $table->dateTime('date_arrivee')->nullable();
            $table->dateTime('date_entree_port')->nullable();
            $table->decimal('poids', 15, 3)->nullable();
            $table->decimal('volume', 15, 3)->nullable();
            $table->string('colissage', 20)->nullable();
            $table->dateTime('date_dpi')->nullable();
            $table->string('nom_assureur', 255)->nullable();
            $table->decimal('montant_assure', 20, 3)->nullable();
            $table->string('transitaire_asi', 255)->nullable();
            $table->dateTime('date_obtention_adf')->nullable();
            $table->dateTime('date_obtention_exo')->nullable();
            $table->dateTime('date_liquidation_douane')->nullable();
            $table->string('num_besc', 50)->nullable();
            $table->decimal('montant_besc', 20, 3)->nullable();
            $table->string('num_declaration_douane', 50)->nullable();
            $table->string('ref_facilite_douane', 30)->nullable();
            $table->dateTime('date_paiement_transit_port')->nullable();
            $table->dateTime('date_livraison_site')->nullable();
            $table->dateTime('date_depart_port_arrivee')->nullable();
            $table->dateTime('date_arrivee_site')->nullable();
            $table->integer('temps_mis_aller')->nullable();
            $table->integer('temps_mis_retour')->nullable();
            $table->dateTime('date_chargement_camion')->nullable();
            $table->dateTime('date_arrivee_navire_quai')->nullable();
            $table->dateTime('date_arrivee_douane')->nullable();
            $table->dateTime('date_sortie_douane')->nullable();
            $table->dateTime('date_fin_chargement')->nullable();
            $table->dateTime('date_cr')->nullable();
            $table->string('num_cmd', 30)->nullable();
            $table->decimal('mt_billet_a_ordre', 20, 3)->nullable();
            $table->decimal('montant_facture', 20, 3)->nullable();
            $table->dateTime('date_billet_a_ordre')->nullable();
            $table->decimal('mt_facture_douane', 20, 3)->nullable();
            $table->decimal('mt_facture_commercial', 20, 3)->nullable();
            $table->dateTime('date_besc')->nullable();
            $table->string('etat_expdition', 25)->nullable();
            $table->string('lot', 20)->nullable();
            $table->decimal('montant_credit_relais', 20, 3)->nullable();
            $table->string('ref_credit_relais', 50)->nullable();
            $table->dateTime('date_credit_relais')->nullable();
            $table->dateTime('date_debut_decharg_camion')->nullable();
            $table->dateTime('date_fin_decharg_camion')->nullable();
            $table->dateTime('date_retour_contenaire_vide')->nullable();
            $table->dateTime('date_depart_site')->nullable();
            $table->dateTime('echeance_credit_relais')->nullable();
            $table->integer('freetime')->nullable();
            $table->string('num_facture', 50)->nullable();
            $table->dateTime('date_facture')->nullable();
            $table->string('etat_facture', 50)->nullable();
            $table->dateTime('delai_paiement')->nullable();
            $table->decimal('mt_remb_credit_relais', 20, 3)->nullable();
            $table->dateTime('date_remb_credit_relais')->nullable();
            $table->dateTime('date_paie_fact')->nullable();
            $table->decimal('montant_paie_fact', 20, 3)->nullable();
            $table->dateTime('date_arrivee_prevu_navire')->nullable();
            $table->dateTime('date_arrivee_prevu_site')->nullable();
            $table->bigInteger('code_comp_marit')->nullable();
            $table->dateTime('date_reception_bl')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('expeditions');
    }
};
