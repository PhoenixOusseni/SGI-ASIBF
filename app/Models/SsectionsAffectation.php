<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.SSECTIONS_AFFECTATION.
 */
class SsectionsAffectation extends Model
{
    protected $table = 'ssections_affectation';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'matri_emp',
        'ref_soussect',
        'dated_affect_ss',
        'datef_affect_ss',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'dated_affect_ss' => 'datetime',
            'datef_affect_ss' => 'datetime',
        ];
    }
}
