<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.MOUCHARD_ENTREE.
 */
class MouchardEntree extends Model
{
    protected $table = 'mouchard_entree';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'numentree',
        'user_enreg_ent',
        'date_enreg_ent',
        'user_valid_ent',
        'date_valid_ent',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'date_enreg_ent' => 'datetime',
            'date_valid_ent' => 'datetime',
        ];
    }
}
