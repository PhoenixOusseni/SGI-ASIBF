<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.EXPEDITIONS.
 */
class Expeditions extends Model
{
    protected $table = 'expeditions';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'num_expd',
        'nb_conteneurs',
        'date_depart',
        'date_arrivee',
        'date_entree_port',
        'poids',
        'volume',
        'colissage',
        'date_dpi',
        'nom_assureur',
        'montant_assure',
        'transitaire_asi',
        'date_obtention_adf',
        'date_obtention_exo',
        'date_liquidation_douane',
        'num_besc',
        'montant_besc',
        'num_declaration_douane',
        'ref_facilite_douane',
        'date_paiement_transit_port',
        'date_livraison_site',
        'date_depart_port_arrivee',
        'date_arrivee_site',
        'temps_mis_aller',
        'temps_mis_retour',
        'date_chargement_camion',
        'date_arrivee_navire_quai',
        'date_arrivee_douane',
        'date_sortie_douane',
        'date_fin_chargement',
        'date_cr',
        'num_cmd',
        'mt_billet_a_ordre',
        'montant_facture',
        'date_billet_a_ordre',
        'mt_facture_douane',
        'mt_facture_commercial',
        'date_besc',
        'etat_expdition',
        'lot',
        'montant_credit_relais',
        'ref_credit_relais',
        'date_credit_relais',
        'date_debut_decharg_camion',
        'date_fin_decharg_camion',
        'date_retour_contenaire_vide',
        'date_depart_site',
        'echeance_credit_relais',
        'freetime',
        'num_facture',
        'date_facture',
        'etat_facture',
        'delai_paiement',
        'mt_remb_credit_relais',
        'date_remb_credit_relais',
        'date_paie_fact',
        'montant_paie_fact',
        'date_arrivee_prevu_navire',
        'date_arrivee_prevu_site',
        'code_comp_marit',
        'date_reception_bl',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'nb_conteneurs' => 'integer',
            'date_depart' => 'datetime',
            'date_arrivee' => 'datetime',
            'date_entree_port' => 'datetime',
            'poids' => 'decimal:3',
            'volume' => 'decimal:3',
            'date_dpi' => 'datetime',
            'montant_assure' => 'decimal:3',
            'date_obtention_adf' => 'datetime',
            'date_obtention_exo' => 'datetime',
            'date_liquidation_douane' => 'datetime',
            'montant_besc' => 'decimal:3',
            'date_paiement_transit_port' => 'datetime',
            'date_livraison_site' => 'datetime',
            'date_depart_port_arrivee' => 'datetime',
            'date_arrivee_site' => 'datetime',
            'temps_mis_aller' => 'integer',
            'temps_mis_retour' => 'integer',
            'date_chargement_camion' => 'datetime',
            'date_arrivee_navire_quai' => 'datetime',
            'date_arrivee_douane' => 'datetime',
            'date_sortie_douane' => 'datetime',
            'date_fin_chargement' => 'datetime',
            'date_cr' => 'datetime',
            'mt_billet_a_ordre' => 'decimal:3',
            'montant_facture' => 'decimal:3',
            'date_billet_a_ordre' => 'datetime',
            'mt_facture_douane' => 'decimal:3',
            'mt_facture_commercial' => 'decimal:3',
            'date_besc' => 'datetime',
            'montant_credit_relais' => 'decimal:3',
            'date_credit_relais' => 'datetime',
            'date_debut_decharg_camion' => 'datetime',
            'date_fin_decharg_camion' => 'datetime',
            'date_retour_contenaire_vide' => 'datetime',
            'date_depart_site' => 'datetime',
            'echeance_credit_relais' => 'datetime',
            'freetime' => 'integer',
            'date_facture' => 'datetime',
            'delai_paiement' => 'datetime',
            'mt_remb_credit_relais' => 'decimal:3',
            'date_remb_credit_relais' => 'datetime',
            'date_paie_fact' => 'datetime',
            'montant_paie_fact' => 'decimal:3',
            'date_arrivee_prevu_navire' => 'datetime',
            'date_arrivee_prevu_site' => 'datetime',
            'code_comp_marit' => 'integer',
            'date_reception_bl' => 'datetime',
        ];
    }
}
