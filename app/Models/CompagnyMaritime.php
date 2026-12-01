<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.COMPAGNY_MARITIME.
 */
class CompagnyMaritime extends Model
{
    protected $table = 'compagny_maritime';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'code_comp_marit',
        'intitule_compagny',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'code_comp_marit' => 'integer',
        ];
    }
}
