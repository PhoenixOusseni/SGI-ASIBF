<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.ABSENCES.
 */
class Absences extends Model
{
    protected $table = 'absences';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'id_absence',
        'created_at',
        'updated_at',
        'nb_jours',
        'matri_dem',
        'id_type_absence',
        'id_motif_absence',
        'date_debut',
        'date_fin',
        'moment_journee',
        'hors_bf',
        'contact_domicile',
        'no_contact',
        'numero_contact',
        'matri_chef_section',
        'date_appro_chef',
        'num_mois',
        'etat_absence',
        'sect_dem',
        'avis_chef',
        'ville',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'id_absence' => 'decimal:4',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'nb_jours' => 'decimal:1',
            'id_type_absence' => 'decimal:4',
            'id_motif_absence' => 'decimal:4',
            'date_debut' => 'datetime',
            'date_fin' => 'datetime',
            'hors_bf' => 'integer',
            'contact_domicile' => 'integer',
            'no_contact' => 'integer',
            'date_appro_chef' => 'datetime',
            'num_mois' => 'integer',
            'avis_chef' => 'integer',
        ];
    }
}
